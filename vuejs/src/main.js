import { createApp } from 'vue'
import './style.css'
import App from './App.vue'
import { createRouter, createWebHistory } from 'vue-router'
import routes from './routes'
import 'bootstrap/dist/css/bootstrap.min.css'
import '@fortawesome/fontawesome-free/css/all.min.css'
import 'bootstrap'
import axios from 'axios'
import VueSweetalert2 from 'vue-sweetalert2'
import 'sweetalert2/dist/sweetalert2.min.css'



const  productionBaseUrl = import.meta.env.VITE_productionBaseUrl || window.location.origin
const localBaseUrl = import.meta.env.VITE_localBaseUrl
axios.defaults.baseURL = window.location.hostname === 'localhost' ? localBaseUrl : productionBaseUrl

const router = createRouter({
    history: createWebHistory(),
    routes
})

const app = createApp(App)

app.use(router)
app.mount('#app')
app.use(VueSweetalert2)
//createApp(App).mount('#app')
