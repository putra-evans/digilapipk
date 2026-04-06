
docker service rm webservice-ppdb
echo "Stop Container dan hapus selesai"

docker service create \
--name webservice-ppdb \
--replicas 2 \
--limit-cpu 8 \
--limit-memory 8g \
--restart-condition on-failure \
-p 80:80 \
10.90.59.40:5050/agunglaksmana908/web-service-portal-ppdb:latest

echo "Deploy selesai"
