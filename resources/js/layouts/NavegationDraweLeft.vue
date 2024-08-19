<template>
    <v-navigation-drawer style="height: calc(100%) !important; background-color: #343a40; " v-model="drawerLeft"
        :mini-variant="miniVariant" :clipped="clipped" fixed app class="drawer">
        <!-- Imagen y texto en la parte superior del menú -->
        <v-list-item class="drawer-header" style="background-color: #2f343a; color: #fff;">
            <v-list-item-avatar>
                <v-img src="/img/logo-pakamuros-s.png" max-width="100px" max-height="100px" ></v-img>
            </v-list-item-avatar>
            <v-list-item-content>
                <v-list-item-title>PAKAMUROS SOFT</v-list-item-title>
                <!-- <v-list-item-subtitle>Rol o descripción</v-list-item-subtitle> -->
            </v-list-item-content>
        </v-list-item>
        <v-list>
            <v-list-group v-for="(grupo, i) in _grupos" :key="i" :value="false" :no-action="noAction"
                v-if="grupo.items.length > 0 && barGroup(grupo.clave)"
                :class="{ 'active-item': isActiveGroup(item), 'inactive-item': !isActiveGroup(item) }"
                @click="setActiveGroup(grupo)">
                <!-- <v-list-group --#343a40
            v-for="(grupo, i) in _grupos"
            :key="i"
            :value="isActiveGroup(grupo)"  
            @click="toggleGroup(grupo)"  

            :no-action="noAction"
            v-if="grupo.items.length > 0 && barGroup(grupo.clave)"
        > -->
                <template #prependIcon>
                    <!-- <VueIcon :icon="grupo.icon"></VueIcon> -->
                    <!-- <VueIcon :icon="grupo.icon" class="embossed-icon"></VueIcon>-->
                    <VueIcon :icon="grupo.icon" style="margin-left: 5px;   color: #ffffff"></VueIcon>

                </template>

                <!-- <template v-slot:activator>
                    <v-list-item-content>
                        <v-list-item-title style="color:#ffffff">
                            <div class="text-wrap">
                                {{ grupo.title }}
                            </div>
                        </v-list-item-title>
                    </v-list-item-content>
                </template> -->
                <template v-slot:activator>
                    <v-list-item-content>
                        <v-list-item-title :style="{
                            color: isActiveGroup(grupo) ? '#ffffff' : '#ffffff57', // Blanco cuando está activo, tono más bajo cuando está inactivo
                          }" class="v-list-item-title">
                            {{ grupo.title }}
                            <!-- <v-list-item-title style="color: #1e3a8a;" > -->
                            <!-- <div class="text-wrap">
                                {{ grupo.title }}
                            </div> -->
                        </v-list-item-title>
                    </v-list-item-content>
                </template>
                <!-- <v-list-item
                    v-for="(item, j) in grupo.items"
                    :key="j"
                    :to="item.to"
                    router
                    exact
                    v-if="barItem(item.clave)"
                 style="margin-left: 10%; color:#ffffff;"
                > -->
                <!-- <v-list-item
                v-for="(item, j) in grupo.items"
                :key="j"
                :to="item.to"
                router
                exact
                v-if="barItem(item.clave)"
                :class="{'white-background': isActive(item)}"
                @click="setActive(item)"
                style="margin-left: 10%; color: #ffffff;"
            >
             -->
                <!-- <v-list-item
             v-for="(item, j) in grupo.items"
             :key="j"
             :to="item.to"
             router
             exact
             v-if="barItem(item.clave)"
             :class="{'white-background': isActive(item)}"
             @click="setActive(item)"
             style="margin-left: 10%; color: #ffffff;"
         > -->
                <v-list-item v-for="(item, j) in grupo.items" :key="j" :to="item.to" router exact class="primary--text"
                    :class="{ 'active-item': isActive(item), 'inactive-item': !isActive(item) }"
                    @click="setActive(item)">
                    <!-- ml-3 -->
                    <v-list-item-action>
                        <!-- <VueIcon :icon="item.icon" style="color: #333;fill: #000;"></VueIcon> -->
                        <!-- <v-icon class="embossed-icon2">{{ item.icon }}</v-icon> -->

                    </v-list-item-action>
                    <v-list-item-content>
                        <v-list-item-title :style="{
                            color: isActive(item) ? '#eff2f6' : 'rgba(5, 5, 5, 0.5)',
                          }" class="v-list-item-title">
                            <!-- <div class="text-wrap" style="width: 6rem">
                                {{ item.title }}
                            </div> -->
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
    color: #fff !important;
  }

   .v-application .v-list-item.inactive-item .v-list-item-title {
    color: #ffffff57 !important;
    color: #9e9e9e;

  }
   

.v-application .primary--text {
    color: #4b545c !important;
    caret-color: #1976d2 !important;
}
.v-list-item-title {
    white-space: normal; /* Permite el ajuste del texto en varias líneas */
    word-break: break-word; /* Rompe palabras largas para evitar el desbordamiento */
    overflow: visible; /* Asegura que el contenido no esté oculto */
    font-family: "Source Sans Pro", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol";
    line-height: 1;
    margin-left: 0px; /* Asegúrate de que el contenido no tenga margen izquierdo adicional */

}
.v-list-item__icon {
    color: #ffffff !important; /* Esto forzará que todos los íconos sean blancos */
   
  }
  .theme--light.v-icon {
    color: rgba(255, 255, 255, 0.7) !important;
}
 
</style>
