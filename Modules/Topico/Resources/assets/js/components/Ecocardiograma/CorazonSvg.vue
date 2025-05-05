<template>
  <div class="svg-interactive-container">
    <div class="svg-wrapper d-flex justify-center">
      <img src="/img/heart.png" width="450" class="original-svg" alt="Corazón interactivo">
      
      <svg class="interactive-overlay" viewBox="0 0 965 1280" xmlns="http://www.w3.org/2000/svg">
        <polygon
          points="295,488 302,486 306,486 315,492 316,498 316,505 325,518 332,528 344,535 352,538 360,548 384,603 380,629 363,610 344,585 328,560 314,535 304,510"
          stroke="#1e1d1d" 
          stroke-width="5"
          fill="#ff82cd"   
        />
        <!-- Grupos de zonas interactivas -->
        <g v-for="(zone, index) in zones" :key="zone.id">
          <!-- Zonas con paths -->
          <template v-if="zone.usePath">
            <path
              v-for="(path, pathIndex) in zone.paths"
              :key="`${zone.id}-path-${pathIndex}`"
              :d="path.d"
              :fill-rule="path.fillRule || 'nonzero'"
              class="zone"
              :class="[`zone-${zone.id}`, { 'active': hoveredZone === zone.id }]"
              @click="openModal(zone, $event)"
              @mouseover="showTooltip(zone, $event)"
              @mouseout="hideTooltip"
              @mousemove="moveTooltip"
            />
          </template>
          
          <!-- Zonas con polígonos -->
          <polygon
            v-for="(polygon, polyIndex) in zone.polygons"
            v-else
            :key="`${zone.id}-${polyIndex}`"
            :points="polygon.coords"
            class="zone"
            :class="[`zone-${zone.id}`, { 'active': hoveredZone === zone.id }]"
            @click="openModal(zone, $event)"
            @mouseover="showTooltip(zone, $event)"
            @mouseout="hideTooltip"
            @mousemove="moveTooltip"
          />
        </g>
      </svg>

      <!-- Tooltip personalizado -->
      <div 
        v-if="currentTooltip" 
        class="custom-tooltip" 
        :style="tooltipStyle"
      >
        {{ currentTooltip.title }}
      </div>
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
      currentTooltip: null,
      tooltipStyle: {
        left: '0px',
        top: '0px'
      },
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
              coords: "146,133, 156,310, 160,393, 161,412, 160,480, 157,495, 160,503, 162,510, 164,525, 172,536, 180,540, 183,542, 186,545, 195,548, 205,549, 215,550, 225,550, 255,542, 275,530, 287,515, 293,500, 295,496, 291,472, 290,440, 287,410, 285,380, 265,139, 260,130, 250,120, 240,114, 230,111, 220,109, 205,108, 195,109, 185,111, 175,113, 160,120"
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
          id: "auricula-derecha",
          title: "Aurícula Derecha",
          description: "Información sobre la aurícula derecha...",
          borderColor: "#02c5b2",
          usePath: true,
          paths: [
            {
              // Path combinado que excluye realmente el área interior
              d: "M168,533 L168,555 L166,590 L163,625 L158,650 L151,680 L145,710 L144,716 L144,734 L144,752 L146,780 L151,810 L160,840 L178,880 L201,915 L214,932 L230,949 L243,961 L245,964 L243,950 L245,940 L252,925 L260,915 L275,904 L295,895 L315,891 L335,893 L354,898 L337,872 L333,860 L332,842 L333,825 L341,801 L350,789 L360,783 L370,780 L377,780 L373,764 L374,745 L375,705 L380,630 L348,590 L321,550 L311,530 L298,496 L292,510 L281,525 L265,537 L245,547 L230,550 L225,551 L205,551 L195,549 L178,541 Z M250,686 L220,697 L205,709 L192,725 L188,737 L185,743 L184,750 L184,760 L190,775 L200,786 L212,792 L225,794 L238,792 L250,790 L270,780 L286,766 L297,745 L299,742 L300,734 L301,720 L299,712 L295,700 L288,693 L270,685 Z",
              fillRule: "nonzero",
              // Añade esta propiedad para la interactividad
              style: "pointer-events: none"
            },
          ],
          // Path adicional solo para la parte interactiva
          excludeFromInteraction: "M168,533 L168,555 L166,590 L163,625 L158,650 L151,680 L145,710 L144,716 L144,734 L144,752 L146,780 L151,810 L160,840 L178,880 L201,915 L214,932 L230,949 L243,961 L245,964 L243,950 L245,940 L252,925 L260,915 L275,904 L295,895 L315,891 L335,893 L354,898 L337,872 L333,860 L332,842 L333,825 L341,801 L350,789 L360,783 L370,780 L377,780 L373,764 L374,745 L375,705 L380,630 L348,590 L321,550 L311,530 L298,496 L292,510 L281,525 L265,537 L245,547 L230,550 L225,551 L205,551 L195,549 L178,541 Z",
          
        },
        {
          id: "ventriculo-derecho",
          title: "Ventrículo Derecho",
          description: "Información sobre la Ventrículo Derecho...",
          borderColor: "#3ede4a",
          polygons: [
            {
              coords: "252,972, 274,990, 309,1013, 339,1028, 369,1041, 450,1070, 495,1082, 540,1093, 590,1103, 630,1109, 660,1110, 680,1110, 694,1106, 700,1100, 700,1096, 699,1090, 697,1085, 695,1081, 680,1059, 650,1024, 625,995, 599,960, 590,945, 578, 920, 563,880, 551,845, 542,825, 505,780, 500,790, 492,800, 480,806, 465,810, 444,811, 446,876, 436,876, 434,810, 415,809, 398,803, 388,796, 386,800, 380,803, 367,813, 359,830, 356,850, 358,865, 363,882, 385,922, 370,919, 350,915, 330,914, 314,919, 300,925, 285,936, 275,948, 270,956, 268,964, 263, 970, 255,972"
            },
          ]
        },

        {
          id: "septum-interarterial",
          title: "Séptum Interarterial",
          description: "Información sobre la Séptum Interarterial...",
          borderColor: "#3ede4a",
          polygons: [
            {
              coords: "295,488 302,486 306,486 315,492 316,498, 316,505 325,518 332,528 344,535 352,538 360,548     384,603   380,629 363,610 344,585 328,560 314,535 304,510"
            },
          ]
        },

        {
          id: "septum-interventricular",
          title: "Séptum Interventricular",
          description: "Información sobre la Séptum Interventricular...",
          borderColor: "#3ede4a",
          polygons: [
            {
              coords: "503,745 504,775 524,800 542,823 549,835 569,890 583,925, 600,956 634,1000 669,1040 688,1064 698,1080 703,1094 778,1066, 770,1064 758,1055 744,1038 714,985 698,950 689,935 664,900 646,880 626,860 603,840 585,828 554,800 "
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
        },

        // para valvulas -------------------------------------------------------------------  390,794 200,300
        {
          id: "valvula-tricuspide",
          title: "Válvula Tricúspide",
          description: "Estado de la Válvula Tricúspide...",
          borderColor: "#8b661a",
          polygons: [
            {
              coords: "250,967 261,971 268,964 274,950 292,927 315,915 335,911 355,912 386,918 375,900 366,885 361,872 358,860 357,844 361,825 368,810 380,801 386,798 389,795 387,790 379,779 368,780 355,785 342,800 334,820 332,835 333,850 337,866 347,885 357,899 340,893 320,889 300,892 280,900 262,912 251,927 244,945 244,958"
            }
          ]
        }
      ]
    }
  },
  methods: {
    showTooltip(zone, event) {
      this.hoveredZone = zone.id;
      this.currentTooltip = zone;
      this.moveTooltip(event);
    },
    hideTooltip() {
      this.hoveredZone = null;
      this.currentTooltip = null;
    },
    moveTooltip(event) {
      if (!this.currentTooltip) return;
      this.tooltipStyle = {
        left: `${event.clientX + 15}px`,
        top: `${event.clientY + 15}px`
      };
    },
    openModal(zone, event) {
      // Verificar si el evento existe
      if (!event) {
        this.$emit('heart-part-click', {
          id: zone.id,
          title: zone.title
        });
        this.modal = {
          show: true,
          content: zone
        };
        return;
      }

      // Solo para la aurícula derecha verificamos la posición del click
      if (zone.id === "auricula-derecha") {
        try {
          // Obtener las coordenadas del click relativo al SVG
          const svg = event.currentTarget.closest('svg');
          const point = svg.createSVGPoint();
          point.x = event.clientX;
          point.y = event.clientY;
          const svgPoint = point.matrixTransform(svg.getScreenCTM().inverse());
          
          // Coordenadas aproximadas del área a excluir (vena cava inferior)
          const excludedArea = [
            [250, 686], [220, 697], [205, 709], [192, 725], [188, 737],
            [185, 743], [184, 750], [184, 760], [190, 775], [200, 786],
            [212, 792], [225, 794], [238, 792], [250, 790], [270, 780],
            [286, 766], [297, 745], [299, 742], [300, 734], [301, 720],
            [299, 712], [295, 700], [288, 693], [270, 685]
          ];
          
          // Verificar si el punto está dentro del área excluida
          if (this.isPointInPolygon(svgPoint.x, svgPoint.y, excludedArea)) {
            return; // No hacer nada si el click fue en la vena cava
          }
        } catch (error) {
          console.error("Error procesando coordenadas:", error);
          // Continuar con el modal si hay error en el cálculo
        }
      }
      
      // Emitir el evento si no está en área excluida
      this.$emit('heart-part-click', {
        id: zone.id,
        title: zone.title
      });
      
      // Abrir el modal
      this.modal = {
        show: true,
        content: zone
      };
    },

    // Función auxiliar para detectar si un punto está dentro de un polígono
    isPointInPolygon(x, y, polygon) {
      let inside = false;
      for (let i = 0, j = polygon.length - 1; i < polygon.length; j = i++) {
        const xi = polygon[i][0], yi = polygon[i][1];
        const xj = polygon[j][0], yj = polygon[j][1];
        
        const intersect = ((yi > y) !== (yj > y))
          && (x < (xj - xi) * (y - yi) / (yj - yi) + xi);
        if (intersect) inside = !inside;
      }
      return inside;
    }
  }
}
</script>

<style scoped>
.svg-interactive-container {
  position: relative;
  /* display: inline-block; */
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
  fill: rgba(140, 30, 160, 0.5);
  stroke: #000000;
}

.zone-vena-pulmonar-derecha:hover,
.zone-vena-pulmonar-derecha.active {
  fill: rgba(140, 100, 20, 0.5);
  stroke: #000000;
}
.zone-vena-pulmonar-izquierda:hover,
.zone-vena-pulmonar-izquierda.active {
  fill: rgba(140, 100, 20, 0.5);
  stroke: #000000;
}
.zone-vena-cava-superior:hover,
.zone-vena-cava-superior.active {
  fill: rgba(80, 30, 200, 0.5);
  stroke: #000000;
}
.zone-vena-cava-inferior:hover,
.zone-vena-cava-inferior.active {
  fill: rgba(80, 30, 200, 0.5);
  stroke: #000000;
}
.zone-auricula-derecha:hover,
.zone-auricula-derecha.active {
  fill: rgba(10, 200, 180, 0.5);
  stroke: #000000;
}
/* Añade esto a tus estilos existentes */
.zone-auricula-derecha {
  fill-rule: evenodd;
  stroke-linejoin: round;
}
.zone-ventriculo-derecho:hover,
.zone-ventriculo-derecho.active {
  fill: rgba(50, 220, 70, 0.5);
  stroke: #000000;
}
.zone-septum-interarterial:hover,
.zone-septum-interarterial.active {
  fill: rgba(205, 0, 50, 0.5);
  stroke: #000000;
}
.zone-septum-interventricular:hover,
.zone-septum-interventricular.active {
  fill: rgb(205, 0, 50, 0.5);
  /* stroke: #880425; */
  stroke: #000000;
}
.zone-valvula-tricuspide:hover,
.zone-valvula-tricuspide.active {
  fill: rgba(0, 106, 205, 0.5);
  /* stroke: #880425; */
  stroke: #000000;
}


/* Estilo para zonas con múltiples polígonos 
.zone:hover ~ .zone {
  fill-opacity: 0.5; /* Hace más transparente los polígonos secundarios
} */
 .custom-tooltip {
  position: fixed;
  background: rgba(0, 0, 0, 0.85);
  color: white;
  padding: 8px 16px;
  border-radius: 4px;
  font-size: 14px;
  pointer-events: none;
  z-index: 1000;
  transform: translate(-90px, 10px);
  max-width: 200px;
  text-align: center;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}
</style>