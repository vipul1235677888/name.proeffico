pipeline {
    agent any

    options {
        skipDefaultCheckout(true)
        timestamps()
    }

    stages {

        stage('Checkout') {
            steps {
                checkout scm
            }
        }

        stage('Validate') {
            steps {
                sh '''
                    set -e

                    echo "Checking deployment files..."

                    test -f Dockerfile
                    test -f docker-compose.yml
                    test -f deploy.sh
                    test -f database/init.sql

                    echo "Repository validation successful"
                '''
            }
        }

        stage('PHP Syntax Check') {
            steps {
                sh '''
                    set -e

                    docker run --rm \
                      -v "$WORKSPACE:/var/www/html" \
                      -w /var/www/html \
                      php:8.4-cli \
                      sh -c 'find . -type f -name "*.php" -print0 | xargs -0 -r -n1 php -l'
                '''
            }
        }

        stage('Deploy to Docker') {
            when {
                branch 'main'
            }

            steps {
                sh '''
                    set -e

                    ENV_FILE="/var/www/name.proeffico/.env"

                    if [ ! -r "$ENV_FILE" ]; then
                        echo "ERROR: Jenkins cannot read $ENV_FILE"
                        exit 1
                    fi

                    # Reuse the existing environment file.
                    ln -sfn "$ENV_FILE" "$WORKSPACE/.env"

                    # Preserve the existing Compose project and database volume.
                    docker compose \
                      -p nameproeffico \
                      --env-file "$ENV_FILE" \
                      config -q

                    docker compose \
                      -p nameproeffico \
                      --env-file "$ENV_FILE" \
                      up -d --build --remove-orphans

                    echo "Checking application..."

                    for i in $(seq 1 30); do
                        if curl -fsS http://127.0.0.1:8083/ >/dev/null; then
                            echo "Application is responding"
                            exit 0
                        fi

                        sleep 2
                    done

                    echo "Application health check failed"
                    docker compose -p nameproeffico ps
                    docker compose -p nameproeffico logs --tail=100
                    exit 1
                '''
            }
        }
    }

    post {
        success {
            echo 'Pipeline completed successfully.'
        }

        failure {
            echo 'Pipeline failed. Check the console output.'
        }
    }
}
