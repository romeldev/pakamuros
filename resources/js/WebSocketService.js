/*import io from 'socket.io-client';

const socket = io('http://localhost:3000');

export default socket;*/

const http = require('http');
const server = http.createServer();
const io = require('socket.io')(server);

io.on('connection', (socket) => {
  console.log('Cliente conectado');

  socket.on('mensaje', (data) => {
    console.log('Mensaje recibido:', data);
    // Aquí puedes procesar el mensaje recibido y emitir eventos a otros clientes si es necesario
  });

  socket.on('disconnect', () => {
    console.log('Cliente desconectado');
  });
});

const PORT = 3000;
server.listen(PORT, () => {
  console.log(`Servidor WebSocket escuchando en el puerto ${PORT}`);
});