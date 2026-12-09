# Dockerfile revisado: multi-stage, versión fija, sin root y sin secretos.

# ---------- Etapa 1: la cocina (compilar) ----------
FROM node:22-alpine AS build
WORKDIR /app
# Primero solo la lista de dependencias: si no cambia, Docker reutiliza esta capa (caché)
COPY package*.json ./
RUN npm ci
COPY tsconfig.json ./
COPY src ./src
RUN npm run build

# ---------- Etapa 2: el plato (ejecutar) ----------
FROM node:22-alpine
WORKDIR /app
ENV NODE_ENV=production
# Solo nos traemos el resultado compilado; TypeScript y el código fuente se quedan fuera
COPY --from=build /app/dist ./dist
# La imagen oficial de Node ya trae el usuario "node", sin privilegios
USER node
EXPOSE 3000
CMD ["node", "dist/index.js"]
