<script setup>
import ShowUser from '../components/ShowUser.vue';
import axios from 'axios';
import { onMounted, ref } from 'vue';
import Header from '../components/Header.vue';
import Pet from '../components/Pet.vue';
import { useRoute, useRouter } from 'vue-router';
import { globalStore } from '../userStore.js'
import Zapis from '../components/Zapis.vue';

const pets = ref([]);
const zapisi = ref([]);
const zapisiOpen = ref(false);
const overlayOpen = ref(false);
const zapisOpen = ref(false);

const router = useRouter();
const route = useRoute();

function getCookie(name) {
    return document.cookie
        .split('; ')
        .find(row => row.startsWith(name + '='))
        ?.split('=')[1];
}

const test = async () => {
    await fetch('http://localhost:8000/api/csrf-token', {
        credentials: 'include'
    });

    await fetch('http://localhost:8000/api/pets/admin/' + route.params.id, {
        method: 'GET',
        headers: {'Content-Type': 'application/json','Accept': 'application/json', 
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': getCookie('XSRF-TOKEN')},
        credentials: 'include',
    }).then(response => response.json())
    .then(data => pets.value = data)
    .catch(error => console.log(error));

    await fetch('http://localhost:8000/api/admin/upcoming/' + route.params.id, {
        method: 'GET',
        headers: {'Content-Type': 'application/json','Accept': 'application/json', 
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': getCookie('XSRF-TOKEN')},
        credentials: 'include',
    }).then(response => response.json())
    .then(data => zapisi.value = data)
    .catch(error => console.log(error));
}

onMounted(() => {
    test();
})
</script>

<template>
    <div id="mainScreenLjubimci">
        <div id="naslovnoLjubimci2">
            <span class="naslov">Nadolazećih pregleda: {{ zapisi.length }}</span>
            <button id="dodajButton" @click="zapisiOpen = !zapisOpen">Pregledaj</button>
        </div>
        <div id="naslovnoLjubimci">
            <span class="naslov">Popis Korisnikovih Ljubimaca</span>
        </div>
        <div id="pets">
            <Pet v-for="pet in pets" @click="goToPets(pet.id)" :petId="pet.id"  :createdAt="pet.created_at" :ime="pet.ime" :vrsta="pet.vrsta" :pasmina="pet.pasmina" :spol="pet.spol" :korisnikId="pet.korisnikId" :datumrodjenja="pet.datumrodjenja"/>
            <div/>
        </div>
    </div>

    <div id="overlayFull2" v-if="zapisiOpen">
        <div id="overlayMain2">
                <span id="close" @click="zapisiOpen = !zapisiOpen">X</span>
                <div class="stupic">
                    <div v-for="zapis in zapisi">
                        <Zapis :id="zapis.id" :tip="zapis.tip" :opis="zapis.opis" :datum="zapis.datum" :sljedecidatum="zapis.sljedecidatum" :petId="zapis.petId"/>
                    </div>
                </div>
        </div>
    </div>
</template>

<style scoped>
.stupic {
    display: flex;
    flex-direction: column;
    width: 45vw;
    gap: 20px;
    margin-bottom: 10px;
}
#naslovnoLjubimci {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    width: 85%;
    align-items: center;
}
#naslovnoLjubimci2 {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    width: 85%;
    align-items: center;
    margin-bottom: -20px;
}
#pets {
    display: flex;
    flex-direction: column;
    gap: 20px;
    width: 100%;
}
#mainScreenLjubimci {
    margin-top: 2%;
    height: 70vh;
    text-align: center;
    font-family: cursive;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 30px;
}
.naslov {
    position: relative;
    font-size: 52px;
    margin: 10px;
}
#inputForma {
    display: flex;
    flex-direction: column;
    gap: 10px;
}
input {
    font-size: 26px;
}
button {
    font-size: large;
}
.inputDatum {
    font-size: 18px;
}
#dodajButton {
    font-size: 46px;
    color: #666666;
    border: 4px solid grey;
    border-radius: 10px;
}

#overlayFull2 {
    position: absolute;
    height: 100vh;
    width: 100vw;
    top: 0px;
    left: 0px;
    display: flex;
    justify-content: center;
    align-items: center;
}
#overlayMain2 {
    display: flex;
    background-color: #77aadddd;
    border: 4px solid blue;
    border-radius: 10px;
    min-height: 40%;
    width: fit-content;
    min-width: 700px;
    padding: 40px;
    flex-direction: column;
    justify-content: center;
}
.buttonEdit {
    font-size: 20px;
    border-radius: 10px;
    border: none;
    background-color: lightblue;
}
#buttonDelete {
    font-size: 20px;
    border-radius: 10px;
    background-color: red;
    border: none;
}
#butonovi {
    display: flex;
    flex-direction: column;
    gap: 10px;
    justify-content: center;
}
#zapisMain {
    display: flex;
    flex-direction: row;
    gap: 20px;
    background-color: #0000DD;
    border-radius: 10px;
    padding: 10px;
}
.redic {
    display: grid;
    grid-template-columns: 1fr 1fr;
    flex-direction: column;
    justify-content: space-between;
    width: 45vw;
    gap: 20px;
    margin-bottom: 10px;
}
#gridPodataka {
    display: flex;
    flex-direction: column;
    gap: 20px;
}
#close {
    display: flex;
    justify-content: right;
    width: 100%;
    font-size: 40px;
    font-weight: bold;
}
.redak {
    display: flex;
    flex-direction: row;
    width: 400px;
    justify-content: space-between;
}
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
#podaciPeta {
    width: 100%;
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    gap: 40px;
}
#podaciDesno {
    text-align: right;
}
#naziv {
    display: flex;
    flex-direction: column;
    align-items: center;
}
#imePeta {
    font-size: 40px;
}
#mainPet {
    min-height: 40vh;
    min-width: 40vw;
    background-color: blue;
    border-radius: 60px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 40px;
    padding: 40px;
}

#wholePetScreen {
    display: flex;
    width: 100%;
    min-height: 88vh;
    align-items: center;
    justify-content: center;
}
</style>