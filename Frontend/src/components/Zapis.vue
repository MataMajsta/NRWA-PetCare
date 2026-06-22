<script setup>
import axios from 'axios';
import { onMounted, ref } from 'vue';

const overlayOpen = ref(false);

const props = defineProps({
    id: Number,
    tip: String,
    opis: String,
    datum: String,
    sljedecidatum: String|null,
    petId: Number
})

function getCookie(name) {
    return document.cookie
        .split('; ')
        .find(row => row.startsWith(name + '='))
        ?.split('=')[1];
}

const deleteZapis = async () => {
    if(confirm('Jeste li sigurni da želite izbrisati ovaj zapis?')) {
        await fetch('http://localhost:8000/api/csrf-token', {
            credentials: 'include'
        });
        const response = await fetch('http://localhost:8000/api/healthrecord/' + props.id, {
            method: 'DELETE',
            headers: {'Content-Type': 'application/json',
            'X-CSRF-TOKEN': getCookie('XSRF-TOKEN'), 
            'X-Requested-With': 'XMLHttpRequest',},
            credentials: 'include',
        }).then(res => console.log(res));
    }
}

const updateZapis = async () => {
    if(!confirm('Jeste li sigurni da ste točno unijeli podatke?'))return;
    await fetch('http://localhost:8000/api/csrf-token', {
        credentials: 'include'
    });

    const response = await fetch('http://localhost:8000/api/healthrecord/' + props.id, {
        method: 'PUT',
        headers: {'Content-Type': 'application/json',
        'X-CSRF-TOKEN': getCookie('XSRF-TOKEN'), 
        'X-Requested-With': 'XMLHttpRequest',},
        credentials: 'include',
        body: JSON.stringify({
            "tip": document.getElementById('selectTip').value,
            "opis": document.getElementById('zapisOpis').value,
            "datum": document.getElementById('datum1').value,
            "sljedecidatum": document.getElementById('datum2').value,
            "petId": props.petId,
        })
    }).then(res => console.log(res));
}

const toggleEdit = () => {
    overlayOpen.value = !overlayOpen.value;
}

const openEdit = async () => {
    await toggleEdit();
    document.getElementById('selectTip').value = props.tip;
    document.getElementById('datum1').value = props.datum.slice(0,10);
    document.getElementById('datum2').value = props.sljedecidatum.slice(0,10);
}

onMounted(() => {
})
</script>

<template>
    <div id="zapisMain">
        <div id="gridPodataka">
            <div class="redic">
                <span>Zapis broj: {{ id }}</span>
                <span>Vrsta zapisa: {{ tip }}</span>
                <span>Opis: {{ opis }}</span>
            </div>
            <div class="stupic">
                <span>Datum pregleda: {{ datum.slice(0,10) }}</span>
                <span v-if="sljedecidatum">Datum sljedećeg pregleda:{{ sljedecidatum.slice(0,10) }}</span>
            </div>
        </div>

        <div id="butonovi">
            <button id="buttonEdit" @click="openEdit">Edit</button>
            <button id="buttonDelete" @click="deleteZapis()">Delete</button>
        </div>
    </div>

    <div id="overlayFull" v-if="overlayOpen">
        <div id="overlayMain">
            <div id="gridPodataka">
                <span id="close" @click="toggleEdit()">X</span>
                <div class="redic">
                    <span>Zapis broj: {{ id }}</span>
                    <span>Vrsta zapisa: 
                        <select id="selectTip">
                            <option value="pregled">Pregled</option><option value="cijepljenje">Cijepljenje</option><option value="terapija">Terapija</option>
                        </select>
                    </span>
                    <span>Opis: <input type="text" id="zapisOpis" :value="opis"/></span>
                </div>
                <div class="stupic">
                    <span>Datum pregleda: <input type="date" id="datum1"/></span>
                    <span>Datum sljedećeg pregleda: <input type="date" id="datum2"/></span>
                </div>
                <button @click="updateZapis()">Potvrdi</button>
            </div>
        </div>
    </div>
</template>

<style scoped>
.stupic {
    display: flex;
    flex-direction: column;
}
#close {
    display: flex;
    justify-content: right;
    width: 100%;
    font-size: 40px;
    font-weight: bold;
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
#buttonEdit {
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
    background-color: #77aadddd;
    border: 4px solid blue;
    border-radius: 10px;
    padding: 10px;
    min-width: 700px;
    justify-content: space-between;
}
.redic {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    width: 100%;
    gap: 15px;
}
#gridPodataka {
    display: flex;
    flex-direction: column;
    gap: 20px;
}
</style>