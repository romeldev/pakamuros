<template>
    <v-navigation-drawer style="height: calc(100%) !important; background-color: #124A71; " v-model="drawerLeft"
        :mini-variant="miniVariant" :clipped="clipped" fixed app class="drawer">
        <!-- Imagen y texto en la parte superior del menú -->
        <!-- <v-list-item class="drawer-header" style="background-color: #124A71; color: #fff;">
            <v-list-item-avatar>
                <v-img src="/img/logo-pakamuros-s.png" max-width="100px" max-height="100px" ></v-img>
            </v-list-item-avatar>
            <v-list-item-content>
                <v-list-item-title style="color: white; font-size: 13px; ">PAKAMUROS SOFT</v-list-item-title>
            </v-list-item-content>
        </v-list-item> -->

        <!-- <v-list-item class="drawer-header" style="background-color: #124A71; color: #fff; display: flex; flex-direction: column; align-items: center; text-align: center;">
            <v-list-item-avatar style="margin-bottom: 4px; "> 
                <v-img src="/img/logo-pakamuros-s.png" max-width="100px" max-height="100px"></v-img>
            </v-list-item-avatar>
            <v-list-item-content style="position: relative; top: -8px;"> 
                <v-list-item-title class="v-list-item-title" style="color: white; font-size: 13px;  font-family: 'Roboto, sans-serif'; ">PAKAMUROS SOFT</v-list-item-title>
            </v-list-item-content>
        </v-list-item> -->
        <v-list-item class="drawer-header" style="background-color: #124A71; color: #fff; display: flex; flex-direction: column; align-items: center; text-align: center;">
            <v-list-item-avatar style="margin-bottom: 4px;"> <!-- Reduce el margen inferior -->
                <v-img src="/img/logo-pakamuros-s.png" max-width="100px" max-height="100px"></v-img>
            </v-list-item-avatar>
            <v-list-item-content style="position: relative; top: -8px;"> <!-- Sube el texto -->
                <v-list-item-title class="v-list-item-title" style="color: white; font-size: 13px; font-family: 'Roboto', sans-serif;">PAKAMUROS SOFT</v-list-item-title>
                <!-- <v-list-item-subtitle>Rol o descripción</v-list-item-subtitle> -->
            </v-list-item-content>
        </v-list-item>
        <hr style="border-color: #ffffff; position: relative; top: -21px;">
        <v-list>
            <v-list-item class="menu-item" style="margin-top: -90px;"> <!-- Ajusta el margen superior -->
                <!-- Contenido del menú -->
            </v-list-item>
            <v-list-group v-for="(grupo, i) in _grupos" :key="i" :value="false" :no-action="noAction"
                v-if="grupo.items.length > 0 && barGroup(grupo.clave)"
                :class="{ 'active-item': isActiveGroup(item), 'inactive-item': !isActiveGroup(item) }"
                @click="setActiveGroup(grupo)">
        
                <template #prependIcon>
                    <!-- <VueIcon :icon="grupo.icon"></VueIcon> -->
                    <!-- <VueIcon :icon="grupo.icon" class="embossed-icon"></VueIcon>-->
                     <VueIcon :icon="grupo.icon" style="margin: 5px; color: #fff;  "  ></VueIcon>

                </template>
 


                <template v-slot:activator>
                    <v-list-item-content>
                        <v-list-item-title :style="{
                            color: isActiveGroup(grupo) ? '#fff' : '#fff', fontFamily: 'Roboto, sans-serif',fontSize: '1rem' // Cyan claro cuando está activo, blanco cuando está inactivo
                          }" class="v-list-item-title">
                            {{ grupo.title }}
                        </v-list-item-title>
                    </v-list-item-content>
                </template>
                 
                <v-list-item v-for="(item, j) in grupo.items" :key="j" :to="item.to" router exact class="primary--text"
    :class="{ 'active-item': isActive(item), 'inactive-item': !isActive(item) }"
    
    @click="setActive(item)"
    style="margin-left: 5%; color: #ffffff;   ">
    
     <!-- <v-list-item-action>
        <VueIcon :icon="item.icon" style="color: #ffffff; width: 16px; margin-right: 2px; line-height: 1; font-size: 0.80rem;"></VueIcon>
        <span style="font-family: 'Roboto', sans-serif; font-size: 0.80rem; line-height: 1;">{{ item.text }}</span>
    </v-list-item-action>  -->
    <v-list-item-action style="display: flex; align-items: center; padding: 0;">
        <VueIcon :icon="item.icon" style="color: #fff; width: 16px; margin-right: 2px; line-height: 1; font-size: 0.80rem; position: relative; top: 6px;"></VueIcon>
        <span style="font-family: 'Roboto', sans-serif; font-size: 0.80rem; line-height: 1;">{{ item.text }}</span>
    </v-list-item-action>

    <v-list-item-content>
        <v-list-item-title :style="{ 
            color: isActive(item) ? '#00ffff' : '#ffffff'
          }" class="v-list-item-title">
            {{ item.title }}
        </v-list-item-title>
    </v-list-item-content>
</v-list-item>

            </v-list-group>
        </v-list>
    </v-navigation-drawer>
</template>

<script>
import { groupsLeft } from '../config/groups';

export default {
  props: ["drawer", "miniVariant", "clipped", "noAction"],
  data() {
    return {
      selectedItem: null, // Para controlar el ítem activo
      activeGroup: null, // Para controlar el grupo activo
    };
  },
  computed: {
    drawerLeft: {
      get() {
        return this.drawer;
      },
      set(val) {
        this.$emit("update:drawer", val);
      },
    },
    _grupos() {
      return (groupsLeft || []).map(grupo => {
        grupo.items = grupo.items.filter(item => this.barItem(item.clave));
        return grupo;
      });
    },
  },
    methods: {
        isActive(item) {
            return this.selectedItem === item;
        },
        setActive(item) {
 
            this.selectedItem = item;
         
        },
        toggleGroup(grupo) {
            if (this.activeGroup === grupo) {
                this.activeGroup = null;
            } else {
                this.activeGroup = grupo;
            }
        },
        isActiveGroup(grupo) {
            return this.activeGroup === grupo;
        },
        setActiveGroup(grupo) {
        this.activeGroup = grupo;
    },
    
    }
};
</script>

<style scoped> 

 

/* Para la barra de desplazamiento completa */
.drawer::-webkit-scrollbar {
    width:1px !important;/* Ancho de la barra de desplazamiento */
}

/* Para la pista de la barra de desplazamiento (fondo) */
.drawer::-webkit-scrollbar-track {
    background: #0c3d5b; /* Color de fondo de la pista */
    border-radius: 5px;
}

/* Para la "thumb" de la barra de desplazamiento (la parte que se mueve) */
.drawer::-webkit-scrollbar-thumb {
   /*  background-color: #00ffff; */
    background-color: #e9eded;/* Color de la "thumb" */
    border-radius: 5px;
    border: 2px solid #124A71; /* Añadir un borde para mejor contraste */
}

/* Opcional: Cambio de color al hacer hover */
.drawer::-webkit-scrollbar-thumb:hover {
    background-color: #008b8b; /* Cambia el color al pasar el cursor */
}

/* Opcional: Estilo del scroll en Firefox */
.drawer {
    scrollbar-width: thin;
    scrollbar-color: #2c6297 #0c3d5b; /* Color de la "thumb" y la pista */
}




 



  .v-list-item:hover {
    background-color: #0c3d5b; /* Un color un poco más oscuro al pasar el cursor */
    color: #00ffff; /* Cambia el color del texto a negro */
  }
  .v-list-item:hover .v-list-item-title {
    color: #00ffff !important; /* Forzar el color negro al hacer hover */
}

/* Para los sub-ítems */
/* Asegurar que los sub-ítems también respondan al hover */
.v-list-item-group .v-list-item:hover {
    background-color: #0c3d5b;
    color: #000000 !important;
  }
  
  .v-list-item-group .v-list-item:hover .v-list-item-title,
  .v-list-item-group .v-list-item:hover .v-list-item-subtitle {
    color: #000000 !important;
  }

/* Eliminar el pseudo-elemento antes */
/*.custom-list-item .v-list-item-title.active-title {
    color: #e8e4e4 !important;
    font-weight: bold;
  }
  
  .custom-list-item .v-list-item-title.inactive-title {
    color: rgba(62, 61, 61, 0.5) !important; 
  }
.drawer {
    z-index: 10; 
  }

  .theme--light.v-list-item:not(.v-list-item--active):not(.v-list-item--disabled) {
    color: rgba(30, 28, 28, 0.52);
}
.v-application .custom-primary-text {
    color: var(--v-primary-base) !important; 
    caret-color: var(--v-primary-darken1) !important; 
  }
  .v-application .primary--text {
    color: #eff2f6 !important;
    caret-color: #1976d2 !important;
}
.inactive-item .v-list-item-title {
    color: rgba(5, 5, 5, 0.5); 
  }
  .active-item .v-list-item-title {
    color: #eff2f6 !important;
    font-weight: bold; 
  }
  .theme--light.v-application {
    background: #4b545c;
    color: rgba(0, 0, 0, 0.87);
}
.theme--light.v-application[data-v-3a6d5138] {
    background: #384047;
    color: rgba(0, 0, 0, 0.87);
}*/


 .v-application .v-list-item.active-item .v-list-item-title {
    color: #00ffff !important;
  }

   .v-application .v-list-item.inactive-item .v-list-item-title {
    color: #fff !important;
    color: #9e9e9e;

  }
   

.v-application .primary--text {
    color: #ffffff !important;
    caret-color: #1976d2 !important;
}
.v-list-item-title {
    white-space: normal; /* Permite el ajuste del texto en varias líneas */
  /*  word-break: break-word; */
    overflow: visible; /* Asegura que el contenido no esté oculto */
    line-height: 1.5;
    margin-left: 0px; /* Asegúrate de que el contenido no tenga margen izquierdo adicional */
    min-height: 0 5px;
    font-family:"Roboto", sans-serif;
}
.v-list-item__icon {
    color: #ffffff !important; /* Esto forzará que todos los íconos sean blancos */
   
  }
  .theme--light.v-icon {
    color: rgba(255, 255, 255, 0.7) !important;
}

</style>
