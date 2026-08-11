/**
 * MoneyFlex CI.
 *
 * The agent needs PHP 8.3+ and Composer on its PATH. No database service is
 * required: the test suite runs against an in-memory SQLite database (see the
 * DB_CONNECTION / DB_DATABASE entries in phpunit.xml), so nothing touches the
 * MySQL database the application uses at runtime.
 *
 * To run it in a container instead of on the agent, swap `agent any` for:
 *
 *     agent { docker { image 'php:8.4-cli'; args '-u root' } }
 *
 * and install Composer inside the image.
 */
pipeline {
    agent any

    options {
        timeout(time: 15, unit: 'MINUTES')
        buildDiscarder(logRotator(numToKeepStr: '20'))
    }

    environment {
        COMPOSER_NO_INTERACTION = '1'
    }

    stages {
        stage('Install') {
            steps {
                run 'composer install --prefer-dist --no-progress --no-interaction'
            }
        }

        stage('Prepare') {
            steps {
                // Artisan needs a .env with an application key to boot, even
                // though the test settings come from phpunit.xml.
                run 'php -r "file_exists(\'.env\') || copy(\'.env.example\', \'.env\');"'
                run 'php artisan key:generate --force'
            }
        }

        stage('Code style') {
            steps {
                // Called through PHP rather than vendor/bin/pint so the same
                // command works on Linux and Windows agents.
                run 'php vendor/laravel/pint/builds/pint --test'
            }
        }

        stage('Tests') {
            steps {
                run 'php -r "is_dir(\'build\') || mkdir(\'build\', 0777, true);"'
                run 'php artisan test --log-junit build/junit.xml'
            }
        }
    }

    post {
        always {
            junit allowEmptyResults: true, testResults: 'build/junit.xml'

            // The generated API contract, handy to download from a build.
            archiveArtifacts(
                artifacts: 'storage/app/private/scribe/openapi.yaml,storage/app/private/scribe/collection.json',
                allowEmptyArchive: true,
                fingerprint: true
            )
        }

        failure {
            echo 'Build failed. Check the "Tests" stage output and the Test Result trend.'
        }
    }
}

/** Run a command on whichever platform the agent happens to be. */
void run(String command) {
    if (isUnix()) {
        sh command
    } else {
        bat command
    }
}
