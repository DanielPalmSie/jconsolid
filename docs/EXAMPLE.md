# How to start a new microservice using the starter kit and our base php 8.4 image.

Prequisites: 
* Docker.
* SSH key with access to pull repositories from our gitlab.
* VPN connected to our office. Unless you are at the office.
* Repository created in the /microservices/ group.
* Access to push to that repository.

* Open a terminal and create a new container using our base php8.4 image and provide it with your ssh key that has access to pull repositories.

```bash
docker run -it -v **/path/to/your/ssh/key**:/root/.ssh/id_rsa gitlab-registry.videoslots.com/utilities/base-php84-fpm:latest bash
```
![Step 1](step_1.png)

* This should pull the base php84 image, create a container with the ssh key mounted as a volume, and bash into the container.
* Inside the container lets run the commands from the readme one by one:

```bash
composer global require laravel/installer
```
![Step 2](step_2.png)

```bash
composer config --global repositories.starter-kit \
  '{"type":"vcs","url":"git@gitlab-ssh.videoslots.com:microservices/starter-kit.git"}'
```
![Step 3](step_3.png)

```bash
export PATH="$HOME/.composer/vendor/bin:$PATH"
```
![Step 4](step_4.png)

```bash
chmod 600 /root/.ssh/id_rsa
```
![Step 5](step_5.png)

```bash
laravel new /tmp/test --using=microservices/starter-kit --git
```

* Install the laravel app normally:
    * Pest
    * Do you want to remove the existing VCS (.git, .svn..) history? [Y,n]? **y**
    * Would you like to run npm install and npm run build? **no**
* Go to the new service
```bash
cd tmp/test
```

* Update the .env.example's database configuration.
```env
DB_CONNECTION=mysql
DB_HOST=database_mysql
DB_PORT=3306
DB_DATABASE=__PROJECT_NAME__   # replace with your project name
DB_USERNAME=root
DB_PASSWORD=lxcpass
```

* Set up git:
```bash
git config --global user.email "<your.email>@immensegroup.com"
git config --global user.name "<your.name>"
git remote add origin git@gitlab-ssh.videoslots.com:microservices/wip/test2.git
#^^ Replace with your repository. It must be with git@; not http://
git branch -M main
git add .
git commit "Initial commit"
git push -uf origin main
```
* There you go, you have successfully created a blank microservice. 
* Have fun coding. 
* Do not forget to read more about the packages it contains and [the microservices documentation](https://wikijs.videoslots.com/home/development/microservices)
* To finish the deployment part to the clusters please follow the [documentation](https://wikijs.videoslots.com/en/home/development/microservices/ci-cd#the-secrets-are-in-a-separate-repository-only-authorized-employees-are-allowed-to-seeaddedit-secrets) and contact the DevOps team to add the secrets for your new microservice.