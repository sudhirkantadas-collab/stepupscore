#!/bin/bash

# ssh-keygen -t ed25519 -C "sudhansu.bhatta@gmail.com"
# cat ~/.ssh/id_ed25519.pub
# ssh -T git@github.com

# Update package lists and install necessary packages
apt install npm -y

# Setup file permissions
folder=/home/user/htdocs/StepUpScore
sudo chown -R user:user $folder
sudo chmod -R 755 $folder

# 0. Set up the application environment
echo "🔄 Setting up the application environment..."
copy .env.example .env

# 1. Install/update Composer packages
echo "🔄 Installing Composer dependencies..."
composer install --no-interaction --prefer-dist --optimize-autoloader

# 3. Generate application key and create storage link
echo "🔑 Generating application key & create storage link..."
php artisan key:generate
php artisan storage:link

#4. Finishing setup
echo "✅ Application setup completed!"
echo "Setup database configuration in the .env file before running the application."
echo "Then run 'php artisan db:seed --class=UserSeeder' to set up the Initial User."
