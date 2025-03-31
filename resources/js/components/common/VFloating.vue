<template>
    <v-container>
      <div
        v-if="showFloating"
        class="floating-box"
        :style="floatingStyle"
      >
      <v-card outlined>
            <v-card-subtitle class="d-flex py-2 draggable custom-title" @pointerdown="startDrag">
                <v-icon left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon x-small @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-subtitle>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pl-0 overflow-y">
                <slot></slot>
            </v-card-text>
        </v-card>
      </div>
    </v-container>  
</template>

<script>
export default {
    props: {
        title: { type: String, default:'Title' },
        icon: { type: String, default: 'mdi-view-module'},
        width: { type: Number, default: 650 },
        maxHeight: { type: Number, default: 700 },
        posX: { type: Number, default: 100},
        posY: { type: Number, default: 100},
        
    },

    data(){
        return {
            showFloating: false,
            dragging: false,
            offsetX: 0,
            offsetY: 0,
            localPosX: 100,
            localPosY: 100,
        };
    },

    watch: {
        posX(newValue) {
            this.localPosX = newValue;
        },
        posY(newValue) {
            this.localPosY= newValue;
        },
    },

    computed:{

        floatingStyle() {
            return {
            '--left': `${this.localPosX}px`,
            '--top': `${this.localPosY}px`,
            '--width': `${this.width}px`,
            '--max-height': `${this.maxHeight}px`
            }
        },
    },
    

    methods:{
        startDrag(event) {
        this.dragging = true;
        this.offsetX = event.clientX - this.localPosX;
        this.offsetY = event.clientY - this.localPosY;
  
        document.addEventListener("pointermove", this.drag);
        document.addEventListener("pointerup", this.stopDrag);
      },

      drag(event) {
        if (this.dragging) {
          this.localPosX = event.clientX - this.offsetX;
          this.localPosY = event.clientY - this.offsetY;
        }
      },

      stopDrag() {
        this.dragging = false;
        document.removeEventListener("pointermove", this.drag);
        document.removeEventListener("pointerup", this.stopDrag);
      },

      close(){
        this.showFloating = false
      },
    }

}
</script>

<style scoped>
    .floating-box {
        position: fixed;
        width: var(--width);
        z-index: 1000;
        background: white;
        border-radius: 8px;
        box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
        left: var(--left);
        top: var(--top)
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

    .overflow-y {
        max-height: var(--max-height);
        overflow-y: auto;
    }
</style>
