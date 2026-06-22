<script setup>
import { onMounted, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import Zapis from '../components/Zapis.vue';


const route = useRoute();
const router = useRouter();

const overlayOpen = ref(false);

const id = route.params.id;

const pet = ref({"id": id, "ime": "Ucitavanje...", "vrsta": "Ucitavanje...", "pasmina": "Ucitavanje...", "datumrodjenja": "Ucitavanje...", "spol": "Ucitavanje...", "korisnikId": "Ucitavanje..."})
const zapisi = ref([]);
const editing = ref(false);

const getPet = async () => {
    await fetch('http://localhost:8000/api/pets/' + id, {
        method: 'GET',
        headers: {'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest',},
        credentials: 'include'
    }).then(res => res.json()).then(data => pet.value = data);
}

const getRecords = async () => {
    await fetch('http://localhost:8000/api/pets/' + id + '/health-records', {
        method: 'GET',
        headers: {'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest',},
        credentials: 'include'
    }).then(res => res.json()).then(data => zapisi.value = data);
}

function getCookie(name) {
    return document.cookie
        .split('; ')
        .find(row => row.startsWith(name + '='))
        ?.split('=')[1];
}

const deletePet = async () => {
    if(!confirm('Jeste sigurni da želite izbrisati ovog ljubimca?'))return;
    await fetch('http://localhost:8000/api/csrf-token', {
        credentials: 'include'
    });

    const response = await fetch('http://localhost:8000/api/pets/' + id, {
        method: 'DELETE',
        headers: {'Content-Type': 'application/json',
        'X-CSRF-TOKEN': getCookie('XSRF-TOKEN'), 
        'X-Requested-With': 'XMLHttpRequest',},
        credentials: 'include'
    }).then(res => {
        console.log(res);
        router.push('/');
    });
}

const createZapis = async () => {
    if(!confirm('Jeste li sigurni da ste točno unijeli podatke?'))return;
    await fetch('http://localhost:8000/api/csrf-token', {
        credentials: 'include'
    });

    const response = await fetch('http://localhost:8000/api/pets/' + id + '/health-records/', {
        method: 'POST',
        headers: {'Content-Type': 'application/json',
        'X-CSRF-TOKEN': getCookie('XSRF-TOKEN'), 
        'X-Requested-With': 'XMLHttpRequest',},
        credentials: 'include',
        body: JSON.stringify({
            "tip": document.getElementById('selectTip').value,
            "opis": document.getElementById('zapisOpis').value,
            "datum": document.getElementById('datum1').value,
            "sljedecidatum": document.getElementById('datum2').value,
        })
    }).then(res => console.log(res));
}

const updater = async () => {
    if(!confirm('Jeste li sigurni da ste točno unijeli podatke?'))return;
    await fetch('http://localhost:8000/api/csrf-token', {
        credentials: 'include'
    });

    const response = await fetch('http://localhost:8000/api/pets/' + id, {
        method: 'PUT',
        headers: {'Content-Type': 'application/json',
        'X-CSRF-TOKEN': getCookie('XSRF-TOKEN'), 
        'X-Requested-With': 'XMLHttpRequest',},
        credentials: 'include',
        body: JSON.stringify({
            "ime": pet.value.ime,
            "vrsta": pet.value.vrsta,
            "pasmina": pet.value.pasmina,
            "datumrodjenja": pet.value.datumrodjenja,
            "spol": pet.value.spol,
            "korisnikId": pet.value.korisnikId
        })
    }).then(res => console.log(res));
}

onMounted(() => {
    getPet();
    getRecords();
})
</script>

<template>
    <div id="wholePetScreen">
        <div id="mainPet">
            <span id="naziv"><input v-if="editing" v-model="pet.ime" type="text" id="imePeta"/><h1 v-else>{{ pet.ime }}</h1> ID: {{ pet.id }}</span>

            <div id="podaciPeta">
                <div id="podaciLijevo" class="podaci">
                    <span><b>Vrsta: </b><span v-if="!editing">{{ pet.vrsta }}</span> <input v-else type="text" v-model="pet.vrsta"/> </span>
                    <span><b>Pasmina: </b><span v-if="!editing">{{  pet.pasmina }}</span> <input v-else type="text" v-model="pet.pasmina"/></span>
                </div>

                <div id="podaciDesno" class="podaci">
                    <span><b>Spol: </b><span v-if="!editing">{{ pet.spol }}</span> <input v-else type="text" v-model="pet.spol"/></span>
                    <span><b>Datum rođenja: </b><span v-if="!editing">{{ pet.datumrodjenja.slice(0,10) }}</span> <input v-else type="date" v-model="pet.datumrodjenja"/></span>
                </div>
            </div>
            <div>
                <button v-if="!editing" @click="editing = true">Uredi ljubimca</button>
                <button v-if="editing" @click="updater()">Ažuriraj</button>&nbsp;
                <button @click="deletePet()" class="deleter">Izbriši ljubimca</button>
            </div>

            <div id="zapisiMain">
                <div class="redak">
                    <span>Zapisi Peta:</span> <button @click="overlayOpen = !overlayOpen">+ Dodaj zapis</button>
                </div>
                <Zapis v-for="zapis in zapisi" :id="zapis.id" :tip="zapis.tip" :opis="zapis.opis" :datum="zapis.datum" :sljedecidatum="zapis.sljedecidatum" :petId="zapis.petId"></Zapis>
            </div>
        </div>
    </div>

    <div id="overlayFull" v-if="overlayOpen">
        <div id="overlayMain">
            <div id="gridPodataka">
                <span id="close" @click="overlayOpen = !overlayOpen">X</span>
                <div class="redic">
                    <span>Dodaj novi zapis</span>
                    <span>Vrsta zapisa: 
                        <select id="selectTip">
                            <option value="pregled">Pregled</option><option value="cijepljenje">Cijepljenje</option><option value="terapija">Terapija</option>
                        </select>
                    </span>
                    <span>Opis: <input type="text" id="zapisOpis"/></span>
                </div>
                <div class="redic">
                    <span>Datum pregleda: <input type="date" id="datum1"/></span>
                    <span>Datum sljedećeg pregleda: <input type="date" id="datum2"/></span>
                </div>
                <button @click="createZapis()">Napravi zapis</button>
            </div>
        </div>
    </div>
</template>

<style scoped>
select {
    font-size: 19px;
}
.deleter {
    background-color: red;
}
input {
    font-size: 22px;
    border-radius: 8px;
}
button {
    font-size: 22px;
    border-radius: 8px;
    background-color: lightblue;
}
#overlayFull {
    position: absolute;
    height: 100vh;
    width: 100vw;
    top: 0px;
    left: 0px;
    display: flex;
    justify-content: center;
    align-items: center;
}
#overlayMain {
    display: flex;
    background-color: #77aadddd;
    border: 4px solid blue;
    border-radius: 10px;
    height: fit-content;
    width: fit-content;
    padding: 40px;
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
    background-color: transparent;
    border-radius: 10px;
    padding: 10px;
}
.redic {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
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
    width: 500px;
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
    background-color: #77aadd56;
    border: 4px solid blue;
    border-radius: 60px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 40px;
    padding: 40px;
    margin-bottom: 30px;
}

#wholePetScreen {
    display: flex;
    width: 100%;
    min-height: 88vh;
    align-items: center;
    justify-content: center;
}
</style>