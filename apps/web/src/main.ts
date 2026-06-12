import '@quasar/extras/material-icons/material-icons.css'
import 'quasar/src/css/index.sass'
import './styles.css'

import { Quasar, Dialog, Notify } from 'quasar'
import { createPinia } from 'pinia'
import { createApp } from 'vue'

import App from './App.vue'
import { router } from './router'

createApp(App)
  .use(createPinia())
  .use(router)
  .use(Quasar, {
    plugins: {
      Dialog,
      Notify,
    },
    config: {
      brand: {
        primary: '#4d8dff',
        secondary: '#48c7bd',
        accent: '#8d71f6',
        dark: '#202a33',
      },
    },
  })
  .mount('#app')
