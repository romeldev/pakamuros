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
        <!-- stroke="000000" -->
        <polygon
          points="97,750 104,810 115,850 137,900 165,940 215,990 250,1020 280,1040 310,1058 350,1080 400,1105 450,1124 500,1141 550,1154 600,1164 650,1170 680,1172 710,1172 730,1171 750,1169 780,1165 810,1157 840,1145 850,1140 865,1125 878,1100 885,1080 891,1055 895,1030 896,1010 898,990 898,970 899,950 898,930 897,910 895,890 893,870 890,850 882,810 870,770 852,720 835,680 826,660 812,634 831,660 844,680 859,710 876,750 889,790 899,830 907,870 912,910 914,940 915,960 915,990 913,1020 909,1050 902,1080 895,1100 886,1120 877,1135 865,1148 850,1157 835,1163 815,1170 795,1175 775,1179 760,1181 745,1183 730,1184 715,1185 705,1186 675,1186 650,1184 625,1182 600,1179 575,1175 550,1170 525,1164 500,1157 475,1149 450,1140 425,1131 400,1120 375,1109 350,1097 325,1083 300,1068 275,1052 250,1035 225,1016 200,995 180,975 160,952 150,938 140,923 132,909 125,896 118,880 112,865 106,849 102,832 98,812 97,800 96,782"
          stroke="#1e1d1d" 
          stroke-width="3"
          fill="#878787"   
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
          <template v-else>
            <!-- Renderizar todos los polígonos -->
            <polygon
              v-for="(polygon, polyIndex) in zone.polygons"
              :key="`${zone.id}-poly-${polyIndex}`"
              :points="polygon.coords"
              class="zone"
              :class="[`zone-${zone.id}`, { 'active': hoveredZone === zone.id }]"
              @click="openModal(zone, $event)"
              @mouseover="showTooltip(zone, $event)"
              @mouseout="hideTooltip"
              @mousemove="moveTooltip"
            />
            
            <!-- Renderizar todos los círculos -->
            <circle
              v-for="(circle, circleIndex) in zone.circles"
              :key="`${zone.id}-circle-${circleIndex}`"
              :cx="circle.cx"
              :cy="circle.cy"
              :r="circle.r"
              class="zone"
              :class="[`zone-${zone.id}`, { 'active': hoveredZone === zone.id }]"
              @click="openModal(zone, $event)"
              @mouseover="showTooltip(zone, $event)"
              @mouseout="hideTooltip"
              @mousemove="moveTooltip"
            />
          </template>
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
          ],
          // O en su lugar podrías usar:
          circles: [
            {
              cx: "195",
              cy: "51",
              r: "34"
            }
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
            },
            {
              coords: "457,308 445,315 435,325 426,340 415,365 412,380 410,400 410,415 410,430 409,445 407,460 402,480 391,550 382,620 379,665 376,700 375,738 379,745 388,750 396,749 403,742 407,732 406,720 403,705 412,717 419,732 422,750 423,767 420,780 417,786 410,793 396,796 390,793 400,801 415,807 434,809 436,876 446,876 444,810 465,808 483,804 490,799 492,796 480,800 469,796 463,790 457,780 455,763 457,745 460,733 466,720 477,707 472,725 475,745 483,760 490,764 502,763 501,745 494,715 493,700 491,670 490,640 492,610 497,570 502,540 510,510 515,492 530,450 546,422 558,406 580,389 620,372 650,365 680,360 710,358 730,356 760,356 780,358 813,361 822,357 829,350 833,342 835,332 835,320 834,310 827,295 816,286 795,285 760,284 730,284 700,285 670,286 645,289 630,290 605,295 580,301 560,305 535,308 515,308 490,307 470,307" 
            }
          ],
          circles: [
            {
              cx: "902",
              cy: "278",
              r: "34"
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
              coords: "860,400, 846,402, 836,400, 550,422, 541,437, 555,433, 570,429, 580,428, 590,427, 600,427, 620,430, 645,434, 660,441, 675,447, 695,461, 715,478, 731,496, 744,516, 757,538, 770,565, 781,592, 783,599, 795,613, 810,610, 825,607, 845,605, 868,603, 882,602, 892,604, 900, 604, 914,590, 918,580, 922,562, 922,550, 918,537, 913,520, 900,507, 893,506, 790,511, 748,514, 770,504, 792,499, 839,497, 855,498, 860,498, 871,491, 879,475, 883,460, 883,436, 879,420, 871,410"
            },
            {
              coords: "620,481, 606,486, 599,495, 598,508, 600,512, 604,525, 612,538, 620,545, 636,560, 652,568, 651,550, 661,549, 664,574, 680,577, 690,577, 700,575, 706,569, 709,564, 710,550, 702,528, 695,519, 685,508, 675,500, 660,491, 645,485, 630,482, 625,481"
            }
          ],
          circles: [
            {
              cx: "966",
              cy: "418",
              r: "34"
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
        },

        {
          id: "valvula-pulmonar",
          title: "Válvula Pulmonar",
          description: "Estado de la Válvula Pulmonar...",
          borderColor: "#8b661a",
          polygons: [
            {
              coords: "375,738 374,752 375,766 379,780 385,788 396,795 410,793 417,786 420,780 424,767 422,750 419,732 412,717 403,705 406,720 407,732 403,742 396,749 388,750  379,745"
            },
            {
              coords: "458,780 463,790 469,796 480,800 492,796 497,790 502,780 502,763 490,764 485,760 477,745 474,725 477,707 466,720 460,733 457,745 455,763"
            }
          ]
        },

        {
          id: "valvula-aortica",
          title: "Válvula Aórtica",
          description: "Estado de la Válvula Aórtica...",
          borderColor: "#8b661a",
          polygons: [
            {
              coords: "522,763 535,778 548,786 556,788 563,788 570,785 578,777 579,765 575,756 566,745 554,736 540,728 525,723 506,721 520,729 532,736 540,745 542,756 540,761 535,763"
            },
            {
              coords: "550,662 554,678 562,695 572,709 585,719 592,722 600,723 614,718 619,712 622,705 620,692 614,685 600,679 598,686 593,689 585,690 570,684 556,672"
            }
          ]
        },

        {
          id: "valvula-mitral",
          title: "Válvula Mitral",
          description: "Estado de la Válvula Mitral...",
          borderColor: "#8b661a",
          polygons: [
            {
              coords: "579,656 592,674 595,675 604,670 615,669 632,673 650,683 666,698 675,710 692,732 696,710 700,682 707,664 720,649 732,639 750,636 755,624 755,616 748,608 735,609 719,618 700,637 690,652 685,668 683,700 674,684 660,666 646,655 630,648 615,645 595,645 585,648"
            }
          ]
        },
        //------------------------------------------- fin valvulas----------------------------------------------
        {
          id: "ventriculo-izquierdo",
          title: "Ventrículo Izquierdo",
          description: "Información sobre la Ventrículo Izquierdo...",
          borderColor: "#3ede4a",
          polygons: [
            {
              coords: "553,788 553,798 570,815 590,832 610,846 632,865 651,885 672,910 690,935 708,970 722,1000 739,1030 751,1048 762,1058 770,1063 775,1064 782,1064 791,1055 800,1040 809,1010 815,970 815,940 813,915 807,880 800,860 786,830 772,800 764,774 757,750 752,720 750,696 750,666 751,636 740,637 728,642 713,655 702,675 696,700 692,732 666,700 650,684 635,674 615,669 605,669 594,674 600,680 608,680 618,688 622,700 621,710 617,716 610,722 601,739 613,739 606,750 667,795 661,803 600,760 593,771 587,761 580,769 579,775 576,780 572,785 560,789  "
            },
          ]
        },
        {
          id: "aorta",
          title: "Aorta",
          description: "Información sobre la Aorta...",
          borderColor: "#3ede4a",
          polygons: [
            {
              coords: "557,408 557,421 666,411 667,400 661,363 640,367 610,375 590,383 570,395"
            },
            {
              coords: "496,570 492,605 491,635 490,660 492,700 500,728 504,745 521,763 525,764 535,763 540,761 542,756 540,745 532,736 520,729 506,721 525,723 540,728 554,736 566,745 575,756 581,768 587,760 593,771 600,760 661,803 667,795 606,750 613,739 601,739 611,722 612,720 614,718 600,723 592,722 585,719 572,709 562,695 554,678 550,662 556,672 570,684 585,690 593,689 598,686 601,681 596,675 594,676 583,665 578,656 "
            },
            {
              coords: "300,323 288,375 287,388 296,489 302,486 306,486 315,492 316,498, 316,505 325,518 332,528 344,535 352,538 360,548 384,603     391,550 402,480 407,460 409,445 410,430 410,415 410,400 412,380 415,365 426,340 435,325 445,315 457,305 470,298 480,295 502,295 520,300 532,307 560,305 580,301 605,295 630,290 644,289 640,275 636,260 626,240 613,220 603,205 600,198 599,188 603,170 612,150 632,118 636,117 640,114 641,110 641,105 640,101 630,85 620,77 608,71 600,68 592,68 583,71 580,75 571,95 560,120 546,145 537,160 528,170 522,171 520,170 518,164 518,145 521,120 525,100 531,75 531,68 528,62 520,57 505,51 485,50 485,50 472,52 460,57 455,64 455,68 457,72 459,85 460,105 459,145 457,162 453,175 448,181 445,183 441,183 433,180 416,160 403,140 393,120 379,90 379,88 378,82 370,76 358,76 345,80 330,89 320,100 316,108 316,116 320,122 326,126 338,145 350,170 353,186 354,205 349,221 336,245 320,275 309,300"
            }
          ]
        },
        {
          id: "pericardio",
          title: "Pericardio",
          description: "Información sobre el Pericardio...",
          borderColor: "#3ede4a",
          polygons: [
            {
              coords: "97,750 104,810 115,850 137,900 165,940 215,990 250,1020 280,1040 310,1058 350,1080 400,1105 450,1124 500,1141 550,1154 600,1164 650,1170 680,1172 710,1172 730,1171 750,1169 780,1165 810,1157 840,1145 850,1140 865,1125 878,1100 885,1080 891,1055 895,1030 896,1010 898,990 898,970 899,950 898,930 897,910 895,890 893,870 890,850 882,810 870,770 852,720 835,680 826,660 812,634 831,660 844,680 859,710 876,750 889,790 899,830 907,870 912,910 914,940 915,960 915,990 913,1020 909,1050 902,1080 895,1100 886,1120 877,1135 865,1148 850,1157 835,1163 815,1170 795,1175 775,1179 760,1181 745,1183 730,1184 715,1185 705,1186 675,1186 650,1184 625,1182 600,1179 575,1175 550,1170 525,1164 500,1157 475,1149 450,1140 425,1131 400,1120 375,1109 350,1097 325,1083 300,1068 275,1052 250,1035 225,1016 200,995 180,975 160,952 150,938 140,923 132,909 125,896 118,880 112,865 106,849 102,832 98,812 97,800 96,782" 
            },
          ]
        },
        {
          id: "auricula-izquierda",
          title: "Aurícula Izquierda",
          description: "Información sobre la Aurícula Izquierda...",
          borderColor: "#3ede4a",
          usePath: true,
          paths: [
            {
              // Path principal que excluye las áreas de las venas
              d: `
                M519,480 L512,500 L503,535 L497,570 L579,656 L585,648 L595,645 L615,645 
                L630,648 L646,655 L660,666 L674,684 L683,700 L685,668 L690,652 L700,637 
                L719,618 L735,609 L748,608 L753,611 L748,590 L740,570 L729,550 L718,530 
                L703,510 L690,495 L672,480 L656,470 L635,462 L625,460 L605,459 L595,459 
                L570,462 L540,471 Z
                M620,481 L606,486 L599,495 L598,508 L600,512 L604,525 L612,538 L620,545 
                L636,560 L652,568 L651,550 L661,549 L664,574 L680,577 L690,577 L700,575 
                L706,569 L709,564 L710,550 L702,528 L695,519 L685,508 L675,500 L660,491 
                L645,485 L630,482 L625,481 Z
              `,
              fillRule: "evenodd" // Esto hace que la segunda parte (vena) se reste del área clickeable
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
  width: 80%;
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
  stroke: #ffffff;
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
.zone-valvula-pulmonar:hover,
.zone-valvula-pulmonar.active {
  fill: rgba(0, 106, 205, 0.5);
  /* stroke: #880425; */
  stroke: #000000;
}
.zone-valvula-aortica:hover,
.zone-valvula-aortica.active {
  fill: rgba(0, 106, 205, 0.5);
  /* stroke: #880425; */
  stroke: #000000;
}
.zone-valvula-mitral:hover,
.zone-valvula-mitral.active {
  fill: rgba(0, 106, 205, 0.5);
  /* stroke: #880425; */
  stroke: #000000;
}
.zone-ventriculo-izquierdo:hover,
.zone-ventriculo-izquierdo.active {
  fill: rgba(50, 220, 70, 0.5);
  stroke: #000000;
}
.zone-aorta:hover,
.zone-aorta.active {
  fill: rgba(160, 0, 0, 0.5);
  stroke: #000000;
}
.zone-auricula-izquierda:hover,
.zone-auricula-izquierda.active {
  fill: rgba(10, 200, 180, 0.5);
  stroke: #000000;
}
.zone-pericardio:hover,
.zone-pericardio.active {
  fill: rgba(255, 255, 255, 0.7);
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