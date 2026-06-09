@setup

	$server = 'danandwill@ext.cronx.co';
	$repo = 'ssh://git@git.cronx.co:4040/wedding/moonshot.git';
	$slack = getenv('SLACK_WEBHOOK_URL');

	$date = ( new DateTime )->format('Y-m-d_H:i:s'); //If you want a clear format you can use 'Y-m-d_H:i:s'
    $env = isset($env) ? $env : "production";

    // Set environment variables
    if ($env == "production") {
        $path = '/var/www/danandwill.com/deployment/releases';
        $appDir = '/var/www/danandwill.com/deployment';
        $healthUrl = 'https://danandwill.com';
    }
    elseif ($env == "staging") {
        $path = '/var/www/dev.danandwill.com/deployment/releases';
        $appDir = '/var/www/dev.danandwill.com/deployment';
        $healthUrl = 'https://dev.danandwill.com';

    }

    if ( substr($path, 0, 1) !== '/' ) throw new Exception('Careful - your deployment path does not begin with /');

	$branch = isset($branch) ? $branch : "master";
	$path = rtrim($path, '/');
	$release = $path.'/'.$date;
@endsetup

@servers(['web' => $server])

@story('deploy')
	deployment_start
	deployment_links
	deployment_composer
	deployment_migrate
	deployment_cache
	deployment_finish
	health_check
	deployment_cleanup
@endstory

@story('rollback')
	deployment_rollback
	health_check
@endstory

@task('deployment_start')
	cd {{ $path }}
	echo "Deployment ({{ $date }}) started"
	git clone {{ $repo }} --branch={{ $branch }} --depth=1 -q {{ $release }}
	echo "Repository cloned"
@endtask

@task('deployment_links')
	cd {{ $path }}
	rm -rf {{ $release }}/storage
    ln -nfs {{ $appDir }}/storage {{ $release }}/storage
    rm -rf {{ $release }}/public/storage
    ln -nfs {{ $release }}/storage/app/public {{ $release }}/public/storage
    echo "Storage directories set up"
	ln -nfs {{ $appDir }}/.env {{ $release }}/.env
	echo "Environment file set up"
@endtask

@task('deployment_composer')
	echo "Installing composer depencencies..."
	cd {{ $release }}
	composer install --no-interaction --quiet --no-dev --prefer-dist --optimize-autoloader
@endtask

@task('deployment_migrate')
	php {{ $release }}/artisan migrate --env={{ $env }} --force --no-interaction
@endtask

@task('deployment_cache')
	php {{ $release }}/artisan view:clear --quiet
	php {{ $release }}/artisan cache:clear --quiet
	php {{ $release }}/artisan config:cache --quiet
	echo "Cache cleared"
@endtask

@task('deployment_finish')
	php {{ $release }}/artisan queue:restart --quiet
	echo "Queue restarted"
	ln -nfs {{ $release }} {{ $appDir }}/current
	echo "Deployment ({{ $date }}) finished"
@endtask

@task('deployment_cleanup')
	cd {{ $path }}
	find . -maxdepth 1 -name "20*" | sort | head -n -1 | xargs rm -Rf
	echo "Cleaned up old deployments"
@endtask


@task('health_check')
	@if ( ! empty($healthUrl) )
		if [ "$(curl --write-out "%{http_code}\n" --silent --output /dev/null {{ $healthUrl }})" == "200" ]; then
			printf "\033[0;32mHealth check to {{ $healthUrl }} OK\033[0m\n"
		else
			printf "\033[1;31mHealth check to {{ $healthUrl }} FAILED\033[0m\n"
		fi
	@else
		echo "No health check set"
	@endif
@endtask


@task('deployment_rollback')
	cd {{ $path }}
	ln -nfs {{ $path }}/$(find . -maxdepth 1 -name "20*" | sort  | tail -n 2 | head -n1) {{ $path }}/current
	echo "Rolled back to $(find . -maxdepth 1 -name "20*" | sort  | tail -n 2 | head -n1)"
@endtask

@finished
	@slack($slack, '#deployments', "Deployment on {$healthUrl}: {$date} complete")
@endfinished

