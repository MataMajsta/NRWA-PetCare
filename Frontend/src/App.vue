<script setup>
import Header from './components/Header.vue';
import { onMounted } from 'vue';
import { globalStore } from './userStore.js';
import { useRouter } from 'vue-router';

const router = useRouter();

const fetchUser = async () => {
  try {
    await fetch('http://localhost:8000/api/auth/user', {
      method: 'GET',
      credentials: 'include'
    }).then(res => res.json()).then(data => {
      globalStore.user = data;
      globalStore.isLoggedIn = true;
      router.push('/');
    });
  } catch(error) {
    router.push('/login');
  };
}

onMounted(() => {
  fetchUser()
})
</script>

<template>
  <Header/>
  <RouterView/>
</template>

<style>
button, input {
    font-family: cursive;
    border-radius: 8px;
    font-size: 21px;
}
body {
  background-color: #0099ab;
  background-image: url(https://t3.ftcdn.net/jpg/02/98/20/18/360_F_298201895_5bPjYW2qPWJ52Wg40H80d8hCAHsPIfpE.jpg);
  font-size: x-large;
  margin: 0px;
  font-family: cursive;
  font-size: 21px;
}
</style>