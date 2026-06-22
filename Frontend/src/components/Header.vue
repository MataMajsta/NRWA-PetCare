<script setup>
import { ref } from 'vue';
import { RouterLink, useRouter } from 'vue-router';
import { globalStore } from '../userStore.js';

const router = useRouter();

const menuOpen = ref(false)

const toggleMenu = () => {
    menuOpen.value = !menuOpen.value;
}

function getCookie(name) {
    return document.cookie
        .split('; ')
        .find(row => row.startsWith(name + '='))
        ?.split('=')[1];
}

const logout = async () => {
    await fetch('http://localhost:8000/api/csrf-token', {
        credentials: 'include'
    });

    await fetch('http://localhost:8000/api/auth/logout', {
        method: 'POST',
        headers: {'Content-Type': 'application/json',
        'X-CSRF-TOKEN': getCookie('XSRF-TOKEN'), 
        'X-Requested-With': 'XMLHttpRequest',},
        credentials: 'include',
    }).then(res => {
        console.log(res);
        globalStore.isLoggedIn = false;
        globalStore.user = {'ime': 'undefined'};
        router.push('/login');
    });
}
</script>

<template>
    <div id="headerMain">
        <span class="logo" @click="router.push('/')">PetCare™</span>
    
        <span @click="toggleMenu" v-if="globalStore.isLoggedIn">
            <span class='logo'>Pozdrav, {{ globalStore.user.ime }}!</span>
            <div id="menuOption" v-if="menuOpen"> 
                <span @click="logout()" class="links">Logout</span>
                <span @click="router.push('/admin')" v-if="globalStore.user.uloga == 'admin'">Admin</span>
            </div>
        </span>

    </div>
</template>

<style>
.links {
    color: white;
    text-decoration: none;
}
#menuOption {
    position: relative;
    right: 0px;
    background-image: radial-gradient(#77aadd99, transparent);;
    border-bottom-right-radius: 40px;
    border-bottom-left-radius: 40px;
    display: flex;
    flex-direction: column;
    width: 360px;
    text-align: center;
}
#headerMain {
    max-width: 100%;
    background-image: linear-gradient(to bottom, #2e2e7d, #77aadd88, transparent);
    color: white;
    font-size: 60px;
    padding: 20px;
    display: flex;
    flex-direction: row;
    justify-content: space-between;
}
.logo {
    cursor: pointer;
}
</style>