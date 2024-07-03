docker build -t romeldiaz/ubuntu-pk .


docker run -d -p 9000:9000 --name mytest romeldiaz/ubuntu-pk
