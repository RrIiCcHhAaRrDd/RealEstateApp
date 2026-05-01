import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'


// https://vite.dev/config/
export default defineConfig({
  plugins: [react()],
  server: {
    allowedHosts: [
      'app.nestled.test', // Your new Herd domain
      '.nestled.test'     // Or use a wildcard to allow any nestled.test subdomain
    ]
  }
})
