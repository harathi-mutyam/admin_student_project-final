Connect to EC2
ssh -i key.pem ubuntu@EC2-PUBLIC-IP
2️⃣ Update Ubuntu
sudo apt update
sudo apt upgrade -y
3️⃣ Install Git
sudo apt install git -y
4️⃣ Install Docker Engine
sudo apt install docker.io -y

Verify:

docker --version
5️⃣ Enable Docker
sudo systemctl enable docker
sudo systemctl start docker

Check status:

sudo systemctl status docker

Press:

q

Correct way to install Docker Compose V2 on Ubuntu

Here’s a step-by-step method that works reliably:

Step 1: Set up Docker’s official repository (if not done already)
```bash
sudo apt update
sudo apt install ca-certificates curl gnupg lsb-release -y

sudo mkdir -p /etc/apt/keyrings
curl -fsSL https://download.docker.com/linux/ubuntu/gpg | sudo gpg --dearmor -o /etc/apt/keyrings/docker.gpg

echo \
  "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.gpg] https://download.docker.com/linux/ubuntu \
  $(lsb_release -cs) stable" | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null

```
Step 2: Update package index

  sudo apt update
  
Step 3: Install Docker Compose plugin

  sudo apt install docker-compose-plugin -y

  docker compose version

  Add your user to the Docker group

This allows you to run Docker commands without sudo:

# Create the docker group if it doesn't exist
sudo groupadd docker

# Add your user to the docker group
sudo usermod -aG docker $USER

# Apply the group change (you need to log out and back in, or run:)
newgrp docker

# Test
```shell
docker ps

docker compose up --build -d

docker compose down -v
```


  
