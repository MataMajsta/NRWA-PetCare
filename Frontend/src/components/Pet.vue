<script setup>
const props = defineProps({
    petId: Number,
    ime: String,
    vrsta: String,
    pasmina: String,
    spol: String,
    korisnikId: Number,
    datumrodjenja: String,
    createdAt: String,
})
</script>

<template>
    <div class="petCard">
        <div class="prvo" id="nazivId"><b>ID: {{ petId }}</b> <b id="imee">{{ ime }}</b></div>
        <div class="prvo"><span><b>Vrsta:</b> {{ vrsta }}</span> <span><b>Pasmina:</b> {{ pasmina }}</span></div>
        <div class="prvo"><span><b>Spol:</b> {{ spol }}</span> <span><b>Datum rođenja:</b> {{ datumrodjenja.slice(0,10) }}</span></div>
        <div class="prvo"><span>Ljubimac dodan: <b>{{ createdAt.slice(0,10) }}</b></span></div>
    </div>
</template>

<style scoped>
#nazivId {
    max-width: 30%;
}
#imee {
    font-size: 45px;
}
.prvo {
    display: flex;
    flex-direction: column;
    text-align: left;
    justify-content: center;
}
.petCard {
    position: relative;
    padding: 20px;
    width: 80%;
    display: flex;
    flex-direction: row;
    gap: 20px;
    border-radius: 20px;
    background-color: transparent;
    border: 4px solid blue;
    justify-content: space-between;
    justify-self: center;
    align-self: center;
}
</style>