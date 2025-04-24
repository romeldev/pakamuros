<template>
  <div class="svg-interactive-container">
    <div class="svg-wrapper d-flex justify-center">
      <img src="/img/heart.png" width="450" class="original-svg" alt="Corazón interactivo">
      
      <svg class="interactive-overlay" viewBox="0 0 965 1280" xmlns="http://www.w3.org/2000/svg">
        <!-- Grupos de zonas con estilos personalizados -->
        <g v-for="(zone, index) in zones" :key="zone.id">
          <!-- Múltiples polígonos para la misma zona -->
          <polygon
            v-for="(polygon, polyIndex) in zone.polygons"
            :key="`${zone.id}-${polyIndex}`"
            :points="polygon.coords"
            class="zone"
            :class="[`zone-${zone.id}`, { 'active': hoveredZone === zone.id }]"
            @click="openModal(zone)"
            @mouseover="hoveredZone = zone.id"
            @mouseout="hoveredZone = null"
          />
        </g>
      </svg>
    </div>

    <v-dialog v-model="modal.show" max-width="500">
      <v-card v-if="modal.content">
        <v-card-title>{{ modal.content.title }}</v-card-title>
        <v-card-text>
          {{ modal.content.description }}
        </v-card-text>
      </v-card>
    </v-dialog>
  </div>
</template>

<script>
export default {
  data() {
    return {
      hoveredZone: null,
      modal: {
        show: false,
        content: null
      },
      zones: [
        {
          id: "vena-cava-superior",
          title: "Vena Cava Superior",
          description: "Información sobre la Vena Cava Superior...",
          borderColor: "#4c1fca",
          polygons: [
            {
              coords: "146,133, 156,310, 160,393, 161,412, 160,480, 155,495, 160,503, 162,510, 164,525, 172,536, 180,540, 183,542, 186,545, 195,548, 205,549, 215,550, 225,550, 255,542, 275,530, 287,515, 293,500, 295,496, 291,472, 290,440, 287,410, 285,380, 265,139, 260,130, 250,120, 240,114, 230,111, 220,109, 205,108, 195,109, 185,111, 175,113, 160,120"
            },
          ]
        },
        {
          id: "vena-cava-inferior",
          title: "Vena Cava Inferior",
          description: "Información sobre la Vena Cava Inferior...",
          borderColor: "#4c1fca",
          polygons: [
            {
              coords: "154,949, 138,1156, 145,1175, 155,1188, 164,1195, 181,1204, 200,1207, 220,1205, 240,1197, 253,1185, 265,1171, 277,1056, 255, 1042, 230,1022, 195,992"
            },
            {
              coords: "250,686, 220,697, 205,709, 192,725, 188,737, 185,743, 184,750, 184,760, 190,775, 200,786, 212,792, 225,794, 238,792, 250,790, 270,780, 286,766, 297,745, 299,742, 300,734, 301,720, 299,712, 295,700, 288,693, 270,685"
            },
          ]
        },
        {
          id: "arteria-pulmonar-derecha",
          title: "Arteria Pulmonar Derecha",
          description: "Información sobre la Arteria Pulmonar Derecha...",
          borderColor: "#811fa7",
          polygons: [
            {
              coords: "154,310,58,298,50,303,44,308,40,316,38,322,37,325,36,330,36,335,35,340,35,344,35,348,36,350,39,360,41,363,47,371,61,380,159,393"
            },
            // Segundo polígono para la misma zona
            {
              coords: "282,321,298,322,288,384" 
            }
          ]
        },
        {
          id: "vena-pulmonar-derecha",
          title: "Vena Pulmonar Derecha",
          description: "Estado de la Vena Pulmonar Derecha...",
          borderColor: "#8b661a",
          polygons: [
            {
              coords: "156,412,50,405,40,415,35,425,30,435,28,444,27,465,30,475,37,490,52,505,152,508,155,485"
            },
            {
              coords: "149,532,20,525,5,540,0,550,-2,560,-3,570,-3,585,3,600,10,612,19,623,123,627"
            }
          ]
        },
        {
          id: "vena-pulmonar-izquierda",
          title: "Vena Pulmonar Izquierda",
          description: "Estado de la Vena Pulmonar Izquierda...",
          borderColor: "#8b661a",
          polygons: [
            {
              coords: "860,400, 846,402, 836,400, 550,422, 541, 437, 555,433, 570,429, 580,428, 590,427, 600,427, 620,430, 645,434, 660,441, 675,447, 695,461, 715,478, 731,496, 744,516, 757,538, 770,565, 782,592, 788,599, 795,613, 810,610, 825,607, 845,605, 868,603, 882,602, 892,604, 900, 604, 914,590, 918,580, 922,562, 922,550, 918,537, 913,520, 902,507, 893,506, 790,511, 748,514, 770,504, 792,499, 839,497, 855,498, 860,498, 873,491, 879,475, 883,460, 883,436, 879,420, 871,410"
            },
            {
              coords: "620,481, 606,486, 599,495, 598,508, 600,512, 604,525, 612,538, 620,545, 636,560, 654,568, 651,550, 661,549, 664,574, 680,577, 690,577, 700,575, 706,569, 709,564, 711,550, 703,528, 695,519, 685,508, 675,500, 660,491, 645,485, 630,482, 625,481"
            }
          ]
        }
      ]
    }
  },
  methods: {
    openModal(zone) {
            // Emite el evento con la información de la zona clickeada
            this.$emit('heart-part-click', {
                id: zone.id,
                title: zone.title
            });
            
            // Opcional: puedes mantener el modal existente si lo necesitas
            this.modal = {
                show: true,
                content: zone
            };
        }
  }
}
</script>

<style scoped>
.svg-interactive-container {
  position: relative;
  display: inline-block;
  max-width: 100%;
}

.svg-wrapper {
  position: relative;
}

.original-svg {
  display: block;
  width: 60%;
  height: auto;
}

.interactive-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  pointer-events: none;
}

.zone {
  pointer-events: all;
  cursor: pointer;
  fill: transparent;
  transition: all 0.3s ease;
  stroke: transparent;
  stroke-width: 2px;
}

/* Estilos dinámicos para cada zona */
.zone-arteria-pulmonar-derecha:hover,
.zone-arteria-pulmonar-derecha.active {
  fill: rgba(129, 31, 167, 0.425);
  stroke: #811fa7;
}

.zone-vena-pulmonar-derecha:hover,
.zone-vena-pulmonar-derecha.active {
  fill: rgba(112, 85, 30, 0.425);
  stroke: #8b661a;
}
.zone-vena-pulmonar-izquierda:hover,
.zone-vena-pulmonar-izquierda.active {
  fill: rgba(112, 85, 30, 0.425);
  stroke: #8b661a;
}
.zone-vena-cava-superior:hover,
.zone-vena-cava-superior.active {
  fill: rgba(61, 43, 126, 0.425);
  stroke: #4c1fca;
}
.zone-vena-cava-inferior:hover,
.zone-vena-cava-inferior.active {
  fill: rgba(61, 43, 126, 0.425);
  stroke: #4c1fca;
}

/* Estilo para zonas con múltiples polígonos 
.zone:hover ~ .zone {
  fill-opacity: 0.5; /* Hace más transparente los polígonos secundarios
} */
</style>