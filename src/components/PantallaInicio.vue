<script setup>
import { ref } from 'vue'

const nick = ref(localStorage.getItem('pinturio_nick') || '')

function jugar() {
  if (nick.value.trim().length < 3) {
    alert('El nick debe tener al menos 3 letras')
    return
  }
  localStorage.setItem('pinturio_nick', nick.value.trim())
  alert('¡Hola, ' + nick.value + '!')
}
</script>

<template>
  <div class="inicio">
    <h1>Pintur.io</h1>
    <p>Escribe tu Nickname</p>
    <input type="text" class="nick" placeholder="Tu nick" v-model="nick" />
    <button @click="jugar">Jugar</button>
  </div>
</template>

<style scoped>
.inicio {
  height: 100dvh;
  box-sizing: border-box;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 16px;
  padding: 24px;
  background: #fff3e6;
}

h1 {
  color: #e65c00;
  font-size: 3rem;
  margin: 0;
}
p {
    color: #e65c00;
    margin: 0;
    font-size: 1rem;
}

.nick {
  width: 100%;
  max-width: 300px;
  padding: 14px;
  font-size: 1.1rem;
  border: 3px solid #000;
  border-radius: 12px;
  background: #fff;
  box-sizing: border-box;
}

button {
  width: 100%;
  max-width: 300px;
  padding: 14px;
  font-size: 1.2rem;
  font-weight: bold;
  color: #fff;
  background: #ff7a00;
  border: 3px solid #000;
  border-radius: 12px;
  cursor: pointer;
}

button:hover {
  background: #e65c00;
}
</style>