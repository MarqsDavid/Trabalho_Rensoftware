module.exports = {
  apps: [{
    name: "api-sqlserver",
    script: "./index.js",
    env: {
      NODE_ENV: "production",
    },
    autorestart: true,
    watch: false,
    max_memory_restart: '1G',
    exp_backoff_restart_delay: 100
  }]
} 