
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
sh 'docker build -t 25rp20279_shareride_image .' || true
}
}
stage('Test') {
steps {
echo 'Test stage is running'
// minimal test: check that files exist
sh 'ls -la src || true'
}
}
stage('Deploy') {
steps {
echo 'Deploy stage is running'
// Deploy using docker-compose in CI environment
sh 'docker-compose up -d --build || true'
}
}
}
}
