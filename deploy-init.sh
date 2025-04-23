#!/bin/bash
set -e

printf "===========================================================\n"
printf "====== EC2 INIT for Laravel-NGINX-PostgresDB Deploy ======\n"
printf "===========================================================\n\n"

printf "====== COPY GitHub SSH deploy key to EC2 ======\n"
scp -i stylist-demo-key.pem -o IdentitiesOnly=yes ~/.ssh/stylistdemo_deploy ubuntu@13.61.146.57:~/.ssh/

printf "====== CONFIGURE SSH on EC2 for GitHub clone ======\n"
ssh -i stylist-demo-key.pem -o IdentitiesOnly=yes ubuntu@13.61.146.57 << 'EOF'
chmod 600 ~/.ssh/stylistdemo_deploy

mkdir -p ~/.ssh
cat <<CONFIG_EOF > ~/.ssh/config
Host github.com
  IdentityFile ~/.ssh/stylistdemo_deploy
  StrictHostKeyChecking no
CONFIG_EOF

chmod 600 ~/.ssh/config
EOF

printf "====== INITIAL CLONE (stylistdemo repo) ======\n"
ssh -i stylist-demo-key.pem -o IdentitiesOnly=yes ubuntu@13.61.146.57 << 'EOF'
cd ~
rm -rf stylistdemo
git clone git@github.com:gyorgybakocs/stylistdemo.git
EOF

printf "\n✅ INIT READY — now run ./upload-env.sh on your local\n"
echo "    then the deploy.sh directly on EC2:\n"
echo "    ssh -i stylist-demo-key.pem -o IdentitiesOnly=yes ubuntu@13.61.146.57"
echo "    cd ~/stylistdemo && ./deploy.sh"
