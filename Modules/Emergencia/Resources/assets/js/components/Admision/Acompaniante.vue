<template>
    <v-container>
        <v-col class="pb-0" cols="12">
            <div class="p-0 m-0 d-flex align-center">
                <p class="mb-0">ACOMPAÑANTE</p>
                <v-spacer></v-spacer>
                <v-checkbox class="custom-checkbox" dense
                    hide-details="auto"
                    v-model="form.VieneSolo"
                    label="Viene Solo"
                    @change="handleVieneSolo"
                ></v-checkbox>
            </div>
            
            <v-divider class="my-1" v-if="!form.VieneSolo"></v-divider>
        </v-col>
        <template v-if="!form.VieneSolo">
            <v-col cols="12">
                <v-container class="p-0">
                    <v-menu
                        v-model="menu"
                        :close-on-content-click="false"
                        transition="scale-transition"
                        offset-y
                        max-height="300"
                    >
                        <!-- Activador del menú -->
                        <template v-slot:activator="{ on, attrs }">
                            <v-text-field
                                hide-details="auto"
                                v-model="form.NombreAcompaniante"
                                label="Apellidos y Nombres"
                                dense
                                outlined
                                v-bind="attrs"
                                v-on="on"
                                @focus="openMenu"
                                @input="filterItems"
                                append-icon="mdi-magnify"
                                @click:append="openMenu()"
                                :error="form.errors.has('NombreAcompaniante')"
                                :error-messages="form.errors.get('NombreAcompaniante')"
                            ></v-text-field>
                        </template>
                        <v-list dense style="max-height: 200px; overflow-y: auto;" v-if="filteredItems.length > 0">
                            <v-list-item
                                v-for="(item, index) in filteredItems"
                                :key="index"
                                @click="selectItem(item)"
                            >
                                <v-list-item-title>{{ item.ApellidosNombres }}</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                </v-container>
            </v-col>
            <v-col cols="12">
                <v-autocomplete dense outlined
                    :items="parentescos"
                    :label="`Parentesco`"
                    v-model="form.IdParentescoAcompaniante"
                    hide-details="auto"
                    :error="form.errors.has('IdParentescoAcompaniante')"
                    :error-messages="form.errors.get('IdParentescoAcompaniante')"
                ></v-autocomplete>
            </v-col>
            <v-col cols="12">
                <v-text-field dense outlined
                    label="Teléfono"
                    v-model="form.TelefonoAcompaniante"
                    hide-details="auto"
                    :error="form.errors.has('TelefonoAcompaniante')"
                    :error-messages="form.errors.get('TelefonoAcompaniante')"
                ></v-text-field>
            </v-col>
            <v-col cols="12">
                <v-text-field dense outlined
                    label="Correo"
                    v-model="form.EmailAcompaniante"
                    hide-details="auto"
                    :error="form.errors.has('EmailAcompaniante')"
                    :error-messages="form.errors.get('EmailAcompaniante')"
                ></v-text-field>
            </v-col>
        </template>
    </v-container>
</template>

<script>

export default {
    props: {
        form: { type: Object },
        //vinculosPaciente: { type: Array},
        parentescos: { type: Array},
    },

    data(){
        return {
            menu: false,
            //vinculosPaciente: [],
            filteredItems: [],
        }
            
    },

    computed: {
    },

    methods: {
        openMenu() {
            this.filteredItems = this.form.Paciente.Vinculos
            this.menu = true
            
            //this.menu = this.filteredItems.length > 0; // Abre el menú si hay datos
        },
        filterItems() {
            this.filteredItems = this.form.Paciente.Vinculos.filter((item) =>
                item.ApellidosNombres.toLowerCase().includes(this.form.NombreAcompaniante.toLowerCase())
            );
            this.menu = this.filteredItems.length > 0;
        },
        selectItem(item) {
            this.form.NombreAcompaniante = item.ApellidosNombres
            this.form.IdParentescoAcompaniante = item.IdParentesco
            this.form.TelefonoAcompaniante = item.Telefono
            this.form.EmailAcompaniante = item.Email
            this.menu = false; 
        },
        clearAcompaniante(){
            this.form.NombreAcompaniante = null
            this.form.IdParentescoAcompaniante = null
            this.form.TelefonoAcompaniante = null
            this.form.EmailAcompaniante = null
        },

        handleVieneSolo(){
            if (this.form.VieneSolo) this.clearAcompaniante()
        }
    }
}
</script>

<style scoped>
    .custom-checkbox >>> .v-label {
        margin-bottom: 0 !important;
    }
</style>