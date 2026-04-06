#!/bin/bash
# Script to install Supervisor and configure Laravel queue worker for Ravi application

set -e

APP_DIR="/home/user/htdocs/StepUpScore"
SUPERVISOR_CONF="/etc/supervisor/conf.d/laravel-worker.conf"
USER="root"
LOG_FILE="/home/user/htdocs/logs/worker.log"
LOG_DIR="/home/user/htdocs/logs"
# Ensure log directory exists
if [ ! -d "$LOG_DIR" ]; then
    echo "Creating log directory $LOG_DIR..."
    sudo mkdir -p "$LOG_DIR"
    sudo chown $USER "$LOG_DIR"
fi

# Install Supervisor if not present
if ! command -v supervisorctl &> /dev/null; then
    echo "Installing Supervisor..."
    sudo apt-get update
    sudo apt-get install -y supervisor
else
    echo "Supervisor already installed."
fi

# Create Supervisor config for Laravel queue worker
cat <<EOF | sudo tee $SUPERVISOR_CONF
[program:laravel-worker]
process_name=%(program_name)s_%(process_num)02d
command=php $APP_DIR/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=$USER
numprocs=4
redirect_stderr=true
stdout_logfile=$LOG_FILE
stopwaitsecs=3600
EOF

echo "Supervisor config created at $SUPERVISOR_CONF."

echo "Reloading Supervisor configuration..."
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start "laravel-worker:*"

echo "Supervisor setup complete."
