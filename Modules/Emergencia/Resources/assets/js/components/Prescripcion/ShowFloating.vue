<template>
    <v-container>
      <v-btn small @click="showFloating = !showFloating">{{ title }}</v-btn>
      <div
        v-if="showFloating"
        class="floating-box"
        :style="{ left: `${posX}px`, top: `${posY}px` }"
      >
        <v-card>
          <v-card-title class="draggable custom-title" @pointerdown="startDrag">
            <span>PRESCRIPCIÓN</span>
            <v-spacer></v-spacer>
            <v-btn icon small @click="close()">
              <v-icon>mdi-close</v-icon>
            </v-btn>
          </v-card-title>
          <v-card-text>
            <ol>
                <li
                    v-for="(text, key) in items" :key="key"
                    v-html="text"
                ></li>
            </ol>
          </v-card-text>
        </v-card>
      </div>
    </v-container>
  </template>
  
  <script>
  export default {
    props: {
        title: { type: String, default: '' },
        items: { type: Array, default: () => [] },
    },
    data() {
      return {
        showFloating: false,
        dragging: false,
        offsetX: 0,
        offsetY: 0,
        posX: 100,
        posY: 100,
      };
    },
    computed: {

    },
    methods: {
      startDrag(event) {
        this.dragging = true;
        this.offsetX = event.clientX - this.posX;
        this.offsetY = event.clientY - this.posY;
  
        document.addEventListener("pointermove", this.drag);
        document.addEventListener("pointerup", this.stopDrag);
      },
      drag(event) {
        if (this.dragging) {
          this.posX = event.clientX - this.offsetX;
          this.posY = event.clientY - this.offsetY;
        }
      },
      stopDrag() {
        this.dragging = false;
        document.removeEventListener("pointermove", this.drag);
        document.removeEventListener("pointerup", this.stopDrag);
      },

      close(){
        this.showFloating = false
      }
    },
  };
  </script>
  
  <style scoped>
  .floating-box {
    position: fixed;
    width: 600px;
    z-index: 1000;
    background: white;
    border-radius: 8px;
    box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
  }
  
  .draggable {
    cursor: move;
    background: #f5f5f5;
    padding: 10px;
    font-size: 24px;
  }

  .custom-title {
    font-size: 16px;
    padding: 8px; 
    }

  </style>
  