const fs = require('fs-extra');
const path = require('path');

const CONFIG_FILE = path.join(process.env.APPDATA, 'api-sqlserver', 'config.json');

class ConfigManager {
    static async saveConfig(config) {
        try {
            await fs.ensureDir(path.dirname(CONFIG_FILE));
            await fs.writeJson(CONFIG_FILE, config, { spaces: 2 });
            return true;
        } catch (error) {
            console.error('Erro ao salvar configuração:', error);
            return false;
        }
    }

    static async loadConfig() {
        try {
            if (await fs.pathExists(CONFIG_FILE)) {
                return await fs.readJson(CONFIG_FILE);
            }
            return null;
        } catch (error) {
            console.error('Erro ao carregar configuração:', error);
            return null;
        }
    }
}

module.exports = ConfigManager; 