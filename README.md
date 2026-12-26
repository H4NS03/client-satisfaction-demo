# Client Satisfaction Demo

A small responsive client-feedback website for practicing GitHub + Docker + Ubuntu Server deployment.

## What it does
- Survey form, client records table, and average rating per office.
- Records are saved in the visitor's browser (localStorage) and can be downloaded as CSV.

## Important limitation
Demo only: no login, server or database. Each browser sees only its own records, so responses from different people are not collected together. Do not enter real personal information.

## Publish on GitHub Pages
1. Create a public repository on GitHub, e.g. `client-satisfaction-demo`.
2. Choose "uploading an existing file", drag in everything inside this folder, and commit to `main`.
3. Open Settings > Pages. Under "Build and deployment", pick "Deploy from a branch", then `main` and `/ (root)`, and Save.
4. After a few minutes, open `https://YOUR-USERNAME.github.io/client-satisfaction-demo/`.

## Deploy locally with Docker
```bash
docker compose up -d --build
```
Open `http://localhost:8080`.

Stop it:
```bash
docker compose down
```

## GitHub + Ubuntu Server deployment
1. Create a new empty GitHub repository, for example `client-satisfaction-demo`.
2. On your Windows laptop, extract this project ZIP.
3. Open Command Prompt in the extracted project folder.
4. Set your Git identity if this is your first Git project:
   ```bash
   git config --global user.name "Your Name"
   git config --global user.email "your-email@example.com"
   ```
5. Initialize and push:
   ```bash
   git init
   git add .
   git commit -m "Initial demo project"
   git branch -M main
   git remote add origin https://github.com/YOUR-USERNAME/client-satisfaction-demo.git
   git push -u origin main
   ```
   Replace `YOUR-USERNAME` with your GitHub username. If Git asks you to authenticate, complete the browser sign-in prompt or use a GitHub-supported authentication method. Do not put a password or token in the command.
6. Start your Ubuntu Server VM and make sure it has network access.
7. Install Git and Docker Engine / Docker Compose plugin on Ubuntu. Follow the official Docker Engine installation guide for your Ubuntu version: https://docs.docker.com/engine/install/ubuntu/
8. Clone the repository:
   ```bash
   git clone https://github.com/YOUR-USERNAME/client-satisfaction-demo.git
   cd client-satisfaction-demo
   ```
9. Build and start the website:
   ```bash
   sudo docker compose up -d --build
   ```
10. Check that the container is running:
    ```bash
    sudo docker compose ps
    sudo docker compose logs
    ```
11. Find the Ubuntu VM IP address:
    ```bash
    hostname -I
    ```
12. On your Windows laptop, open a browser and visit:
    `http://UBUNTU-VM-IP:8080`

## Update after changing the GitHub project
On Ubuntu, from inside the project folder:
```bash
git pull
sudo docker compose up -d --build
```

## GitHub Actions
The included workflow runs a Docker image build check whenever code is pushed to `main` or a pull request targets `main`. It validates the Docker build; it does not automatically deploy to your VM.
