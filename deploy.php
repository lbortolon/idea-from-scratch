<?php

// Stub di ~/dev/www/_setup/stubs/deployer: idea-from-scratch e git@github.com:lbortolon/idea-from-scratch.git li sostituisce il passo 10.1.2.
// dep gira nel container Sail locale; sulla VPS PHP, Composer e Node girano nei container dell'ambiente.

namespace Deployer;

require 'recipe/laravel.php';

set('application', 'idea-from-scratch');
set('repository', 'git@github.com:lbortolon/idea-from-scratch.git');
set('branch', 'main');               // GitHub flow: si rilascia sempre origin/main
set('keep_releases', 5);
set('use_relative_symlink', true);   // current e shared devono funzionare anche montati in /var/www/app

// Cartella dell'ambiente sulla VPS: docker-compose.yaml qui, il codice in app/
set('env_path', '/root/{{application}}');
set('compose', 'docker compose -f {{env_path}}/docker-compose.yaml');

// GitHub accetta una deploy key per un solo repo: ogni progetto usa la sua (passo 10.2.2)
set('git_ssh_command', 'ssh -i /root/.ssh/deploy-{{application}} -o IdentitiesOnly=yes -o StrictHostKeyChecking=accept-new');

host('vps')
    ->set('deploy_path', '{{env_path}}/app')
    ->setSshControlPath('/tmp/dep-vps'); // nel container ~/.ssh non è scrivibile

// Percorso nel container php di un percorso dell'host sotto deploy_path
function in_container(string $path): string
{
    return str_replace(get('deploy_path'), '/var/www/app', parse($path));
}

// artisan come www-data: log e cache creati durante il deploy restano scrivibili da PHP-FPM
set('bin/php', '{{compose}} exec -T -u www-data php php');
set('bin/artisan', fn () => in_container('{{release_or_current_path}}') . '/artisan');

// Composer come root: scrive vendor/ nella release, che è di root
set('bin/composer', fn () => '{{compose}} exec -T -e COMPOSER_ALLOW_SUPERUSER=1 -w '
    . in_container('{{release_or_current_path}}') . ' php composer');

// storage e bootstrap/cache passano a www-data (UID 33 sia sull'host Ubuntu sia nell'immagine PHP)
set('writable_mode', 'chown');
set('http_user', 'www-data');

// storage:link crea public/storage, ma public/ è di root: va lanciato come root
task('artisan:storage:link', function () {
    run('{{compose}} exec -T php php {{bin/artisan}} storage:link');
});

desc('Compila gli asset con Vite in un container Node usa e getta');
task('deploy:assets', function () {
    run('docker run --rm -v {{release_path}}:/app -w /app node:24-slim sh -c "npm ci && npm run build && rm -rf node_modules"');
});
after('deploy:vendors', 'deploy:assets');
