// App de la demo: un servidor web mínimo que cuenta desde dónde se está ejecutando.
// Si lo abres desde un contenedor verás su hostname, su usuario y su PID,
// que es justo lo que aíslan los namespaces de Linux.
import http from "node:http";
import os from "node:os";

const PUERTO = 3000;

const servidor = http.createServer((_peticion, respuesta) => {
  const datos = {
    mensaje: "Hola desde un contenedor",
    hostname: os.hostname(), // namespace UTS: su propio nombre de máquina
    usuario: os.userInfo().username, // root o un usuario sin privilegios
    pid: process.pid, // namespace PID: si es 1, se cree el primer proceso
    node: process.version,
  };
  respuesta.writeHead(200, { "Content-Type": "application/json; charset=utf-8" });
  respuesta.end(JSON.stringify(datos, null, 2));
});

servidor.listen(PUERTO, () => {
  console.log(`Servidor escuchando en el puerto ${PUERTO}`);
});
