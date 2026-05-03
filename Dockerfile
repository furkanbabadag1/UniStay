FROM node:22-alpine
WORKDIR /app

# Copy package files and install dependencies
COPY package.json .
RUN npm install

# Copy source code
COPY . .

# Default command: watch SCSS for changes
CMD ["npm", "run", "watch"]
