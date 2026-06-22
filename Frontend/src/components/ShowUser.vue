<script setup>
import { useRouter } from 'vue-router';

const router = useRouter();

const props = defineProps({
    user: Object,
})
</script>

<template>
    <div id="mainUsers">
        <div>
            <span>ID: {{ user.id }} </span>&nbsp;
            <span>Ime: {{ user.ime }} </span><br/>
            <span>Email: {{ user.email }} </span>&nbsp;
            <span>Uloga: {{ user.uloga }} </span>
        </div>

        <button @click="router.push('/user/' + user.id)">Pregledaj</button>
    </div>
</template>

<style scoped>

</style>