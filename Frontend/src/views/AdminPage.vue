<script setup>
import { ref, onMounted } from 'vue';
import ShowUser from '../components/ShowUser.vue';

const users = ref([]);

function getCookie(name) {
    return document.cookie
        .split('; ')
        .find(row => row.startsWith(name + '='))
        ?.split('=')[1];
}

const postavi = async () => {
    await fetch('http://localhost:8000/api/csrf-token', {
        credentials: 'include'
    });

    await fetch('http://localhost:8000/api/auth/admin/index', {
        method: 'GET',
        headers: {'Content-Type': 'application/json','Accept': 'application/json', 
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': getCookie('XSRF-TOKEN')},
        credentials: 'include',
    }).then(response => response.json())
    .then(data => users.value = data)
    .catch(error => console.log(error));
}

onMounted(() => {
    postavi();
})
</script>

<template>
    <div id="mainUserScreen">
        <h1>Popis korisnika: </h1>
        <div id="korisnici">
            <ShowUser v-for="user in users" :user="user"/>
        </div>
    </div>
</template>

<style scoped>
#korisnici {
    display: flex;
    flex-direction: column;
    gap: 20px;
    font-size: 32px;
    margin-left: 30px;
}
#mainUserScreen {
    margin-left: 30px;
}
</style>