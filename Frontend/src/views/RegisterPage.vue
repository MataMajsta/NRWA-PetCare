<script setup>
import { onMounted, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import Zapis from '../components/Zapis.vue';
import { globalStore } from '../userStore.js';


const route = useRoute();
const router = useRouter();

const id = route.params.id;

const info = ref({'email': 'mate@amadeus.com', 'password': 'password', 'confirmPassword': 'password', 'ime': 'Ime'});

const register = async () => {
    if(!confirm('Jeste li dobro unijeli podatke?'))return;
    try { await fetch('http://localhost:8000/api/auth/register', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest',},
        credentials: 'include',
        body: JSON.stringify({
            "email": info.value.email,
            "password": info.value.password,
            "confirm_password": info.value.confirmPassword,
            "ime": info.value.ime,
        })
    }).then(res => res.json())
    .then(data => {
        console.log(data);
        if(data.status == 'success') {
            globalStore.user = data.user;
            globalStore.isLoggedIn = true;
            router.push('/');
        } else {
            alert(data.message);
        }
    }).catch(error => {
        alert(error);
    });
    } catch(error) {
        console.log(error)
    }
}

onMounted(() => {
    
})
</script>

<template>
    <div id="wholePetScreen">
        <div id="mainPet">
            <span id="naziv"><b id="imePeta">Register</b></span>

                <div id="podaciLijevo" class="podaci">
                    <span>Email: <input v-model="info.email" type="text" placeholder="email"/></span>
                    <span>Password: <input v-model="info.password" type="password" placeholder="password"/></span>
                    <span>Confrim Password: <input v-model="info.confirmPassword" type="password" placeholder="password"/></span>
                    <span>Ime: <input v-model="info.ime" type="text" placeholder="Ime"/></span>
                    <button @click="register()">Registriraj se!</button>
                    <button @click="router.push('login')">Povratak na login</button>
                </div>
            </div>
    </div>
</template>

<style scoped>
#zapisiMain {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 20px;
}
.podaci {
    margin: 10px;
    display: flex;
    flex-direction: column;
}
#podaciLijevo {
    display: flex;
    flex-direction: column;
    gap: 10px;
}
#imePeta {
    font-size: 56px;
}
#mainPet {
    min-height: 40vh;
    min-width: 40vw;
    background-color: transparent;
    border-radius: 60px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 40px;
    padding: 40px;
    font-size: 42px;
}
input, button {
    font-size: 32px;
}

#wholePetScreen {
    display: flex;
    width: 100%;
    min-height: 88vh;
    align-items: center;
    justify-content: center;
}
</style>