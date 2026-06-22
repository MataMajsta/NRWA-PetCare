<script setup>
import { onMounted, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import Zapis from '../components/Zapis.vue';
import { globalStore } from '../userStore.js';


const route = useRoute();
const router = useRouter();

const id = route.params.id;

const info = ref({'email': 'mate@amadeus.com', 'password': 'password'});

const login = async () => {
    await fetch('http://localhost:8000/api/auth/login', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest',},
        credentials: 'include',
        body: JSON.stringify({
            "email": info.value.email,
            "password": info.value.password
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
    });
}

onMounted(() => {
    
})
</script>

<template>
    <div id="wholePetScreen">
        <div id="mainPet">
            <span id="naziv"><b id="imePeta">Login</b></span>

                <div id="podaciLijevo" class="podaci">
                    <span>Email: <input v-model="info.email" type="text" placeholder="email"/></span>
                    <span>Password: <input v-model="info.password" type="password" placeholder="password"/></span>
                    <button @click="login()">Ulogiraj se!</button>
                    <button @click="router.push('/register')">Nemate račun?</button>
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