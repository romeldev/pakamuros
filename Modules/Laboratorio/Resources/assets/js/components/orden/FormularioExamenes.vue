<template>
    <v-card-text>
        <v-row justify="center">
            <v-col class="text-center">
                Exámenes disponibles
                <v-icon>mdi-arrow-right-bold-outline</v-icon> Exámenes seleccionados
            </v-col>
        </v-row>
        <v-row>
            <v-col cols="12" sm="6">
                <v-card>
                    <v-card-title>
                        <v-btn v-show="items.length > 0" @click="addAll"
                            color="primary"><v-col><v-row>Agregar</v-row><v-row>todos</v-row></v-col></v-btn>
                        <v-spacer></v-spacer>
                        <v-text-field v-model="searchItems" append-icon="mdi-magnify" label="Buscar" single-line outlined dense
                            hide-details></v-text-field>
                    </v-card-title>
                    <v-data-table :headers="headers" :items="items" :search="searchItems" disable-sort dense>
                        <template v-slot:item.actions="{ item }">
                            <v-btn color="primary" fab x-small dark @click="add(item)">
                                <v-icon>mdi-plus</v-icon>
                            </v-btn>
                        </template>
                    </v-data-table>
                </v-card>
            </v-col>
            <v-col cols="12" sm="6">
                <v-card>
                    <v-card-title>
                        <v-btn v-show="itemsSelected.length > 0" @click="removeAll"
                            color="error"><v-col><v-row>Remover</v-row><v-row>todos</v-row></v-col></v-btn>
                        <v-spacer></v-spacer>
                        <v-text-field v-model="searchItemsSelected" append-icon="mdi-magnify" label="Buscar" single-line outlined dense
                            hide-details></v-text-field>
                    </v-card-title>
                    <v-data-table :headers="headers" :items="rawItemsSelected" :search="searchItemsSelected" disable-sort dense>
                        <template v-slot:item.actions="{ item }">
                            <v-btn color="error" fab x-small dark @click="remove(item)">
                                <v-icon>mdi-minus</v-icon>
                            </v-btn>
                        </template>
                    </v-data-table>
                </v-card>
            </v-col>
        </v-row>
    </v-card-text>
</template>

<script>
import { mapGetters, mapActions } from "vuex";
export default {
    props: { nuevoFormulario: Boolean, default: true },
    data: () => ({
        //itemsSelected: [],
        headers: [],
        searchItems: "",
        searchItemsSelected: "",
    }),
    computed: {
        ...mapGetters({
            rawItems: "GET_EXAM_PLANTILLAS",
            rawItemsSelected: "GET_EXAMENES_ORDEN",
        }),
        itemsSelected: {
            get() {
                return this.rawItemsSelected;
            },
            set(val) {
                this.$store.commit("SET_EXAMENES_ORDEN", val);
            },
        },
        items: {
            get() {
                return this.rawItems.filter((item) => {
                    return !this.itemsSelected.some((itemSelected) => {
                        return itemSelected.IdExamenPlantilla === item.IdExamenPlantilla;
                    });
                });
            },
        },
    },
    watch: {
        itemsSelected(val) {
            //this.$store.commit("SET_EXAMENES_ORDEN", this.itemsSelected);
        },
        nuevoFormulario(val) {
            if (val) {
                this.reset();
            }
        },
    },
    created() {
        this.fetchExamenes();
        this.headers = [
            { text: "CPT", value: "codigo", width: "5rem", align: 'center' },
            { text: "Descripción", value: "Descripcion" },
            { text: "Acciones", value: "actions", width: "3rem", align: 'center' },
        ];
    },
    methods: {
        ...mapActions({
            fetchExamenes: "FETCH_EXAM_PLANTILLAS",
        }),
        reset() {
            this.itemsSelected = [];
        },
        add(item) {
            let temp = this.itemsSelected;
            temp.push(item);
            this.itemsSelected = temp;
        },
        addAll() {
            let temp = this.itemsSelected;
            this.items.map((item) => {
                temp.push(item);
            });
            this.itemsSelected = temp;
        },
        remove(item) {
            let index = this.itemsSelected.findIndex(
                (x) => x.Descripcion === item.Descripcion
            );
            let temp = this.itemsSelected;
            temp.splice(index, 1);
            this.itemsSelected = temp;
        },
        removeAll() {
            this.itemsSelected = [];
        },
        swalMessage(message, title = "Advertencia!", icon = "warning") {
            Swal.fire({
                title: title,
                text: message,
                icon: icon,
                confirmButtonText: "Ok",
            });
        },
    },
};
</script>

<style></style>
