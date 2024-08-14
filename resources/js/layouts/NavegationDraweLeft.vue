<template>
    <v-navigation-drawer style="height: calc(100%) !important; background-color: #4b545c;" 
    
        v-model="drawerLeft"
        :mini-variant="miniVariant"
        :clipped="clipped" 
        fixed
        app
        class="drawer"
    >
        <v-list>
            <!-- <v-list-group
                v-for="(grupo, i) in _grupos"
                :key="i"
                :value="false"
                :no-action="noAction"
                v-if="grupo.items.length > 0 && barGroup(grupo.clave)"
            > -->
            <v-list-group 
            v-for="(grupo, i) in _grupos"
            :key="i"
            :value="isActiveGroup(grupo)"  
            @click="toggleGroup(grupo)"  
            :no-action="noAction"
            v-if="grupo.items.length > 0 && barGroup(grupo.clave)"
        >
                <template  #prependIcon>
                    <!-- <VueIcon :icon="grupo.icon"></VueIcon> -->
                    <VueIcon :icon="grupo.icon" class="embossed-icon"></VueIcon>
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
                        <v-list-item-title style="color: #ffffff;">
                            <!-- <v-list-item-title style="color: #1e3a8a;" > -->
                            <div class="text-wrap">
                                {{ grupo.title }}
                            </div>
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
         <v-list-item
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
                <!-- ml-3 -->
                    <v-list-item-action>
                        <VueIcon :icon="item.icon" style="color: #333;fill: #000;"></VueIcon>
                        <!-- <v-icon class="embossed-icon2">{{ item.icon }}</v-icon> -->

                    </v-list-item-action>
                    <v-list-item-content>
                        <v-list-item-title>
                            <div class="text-wrap" style="width: 6rem">
                                {{ item.title }}
                            </div>
                        </v-list-item-title>
                    </v-list-item-content>
                </v-list-item>
            </v-list-group>
        </v-list>
    </v-navigation-drawer>
</template>

<script>
import {groupsLeft} from '../config/groups';
export default {
    props: ["drawer", "miniVariant", "clipped", "noAction"],
    data() {
        return {
            activeGroup: null,  // Para controlar el grupo activo
            selectedItem: null, // Para controlar el ítem activo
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
            return (groupsLeft||[]).map(grupo => {
                grupo.items = grupo.items.filter(item => this.barItem(item.clave))
                return grupo;
            })
        }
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
    
    }
};
</script>

<style scoped>
.embossed-icon {
    color: rgb(246, 248, 248);
    text-shadow: 
        1px 1px 0 rgba(0, 0, 0, 0.5),  
        -1px -1px 0 rgba(0, 0, 0, 0.5),  
        1px -1px 0 rgba(0, 0, 0, 0.5),  
        -1px 1px 0 rgba(0, 0, 0, 0.5);  
}
.white-background {
    background-color: rgb(255, 255, 255) !important;
    color: black !important; /* Opcional: Cambia el color del texto si es necesario */
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1), /* Sombra para el efecto de relieve */
                0px 1px 3px rgba(0, 0, 0, 0.08); /* Sombra más suave para dar profundidad */
}
.embossed-icon2 {
    color: rgb(15, 15, 15);
    text-shadow: 
        1px 1px 0 rgba(241, 235, 235, 0.5),  
        -1px -1px 0 rgba(241, 235, 235, 0.5),  
        1px -1px 0 rgba(241, 235, 235, 0.5),  
        -1px 1px 0 rgba(241, 235, 235, 0.5);  
}
.white-background {
    background-color: rgb(240, 243, 245) !important;
    color: black !important;  /* Cambia el color del texto si es necesario */
}

/* Asegura que el fondo blanco también se aplique al submenú desplegado */
/*.v-list-group.v-list-group--active .v-list-item {
  /*  background-color: rgb(255, 255, 255) !important;*/
   /*  color: rgb(240, 239, 239); /* Color del texto negro si es necesario */
   /* box-shadow: 0 8px 16px rgba(6, 1, 72, 0.2), 0 4px 8px rgba(6, 1, 72, 0.2); /* Efecto de relieve más notorio */
    
/*}*/
.drawer {
    z-index: 10; /* Asegura que el menú esté por encima del footer */
  }


</style>
