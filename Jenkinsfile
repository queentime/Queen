pipeline {
    agent any

    stages {
        stage('Checkout') {
            steps {
                echo 'Checkout stage is running'
                checkout scm
            }
        }

        stage('Build') {
            steps {
                echo 'Build stage is running'
                // Correct: the entire command is inside quotes
                sh 'docker build -t 25rp20279_shareride_image . || true'
            }
        }

        stage('Test') {
            steps {
                echo 'Test stage is running'
                sh 'ls -la src || true'
            }
        }

        stage('Deploy') {
            steps {
                echo 'Deploy stage is running'
                sh 'docker-compose up -d --build || true'
            }
        }
    }
}
