module.exports = {
  apps: [{
    name: "api-sqlserver",
    script: "./index.js",
    env: {
      NODE_ENV: "production",
    },
    watch: false,
    instances: 1,
    autorestart: true,
    max_memory_restart: '1G'
  }]
}; 