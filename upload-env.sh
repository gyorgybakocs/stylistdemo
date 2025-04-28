#!/bin/bash
set -e

printf "===================================================\n"
printf "====== UPLOAD .env files to the EC2 instance ======\n"
printf "===================================================\n\n"

printf "====== COPY environment/.env-prod to environment ======\n"
scp -i stylist-demo-key.pem -o IdentitiesOnly=yes environment/.env-prod ubuntu@13.61.253.53:~/stylistdemo/environment/.env-prod

printf "====== COPY stylistdemo/.env-prod to the laravel folder (stylistdemo) ======\n"
scp -i stylist-demo-key.pem -o IdentitiesOnly=yes stylistdemo/.env-prod ubuntu@13.61.253.53:~/stylistdemo/stylistdemo/.env-prod

printf "\n✅ ENV UPLOAD READY — now run the deploy.sh directly on EC2:\n"
echo "    ssh -i stylist-demo-key.pem -o IdentitiesOnly=yes ubuntu@13.61.253.53"
echo "    cd ~/stylistdemo && ./deploy.sh"