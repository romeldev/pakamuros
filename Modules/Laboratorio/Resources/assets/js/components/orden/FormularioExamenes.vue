<template>
    <v-card-text class="pt-0 mt-0">
        <v-row justify="center" dense>
            <v-col class="text-center">
                Exámenes disponibles
                <v-icon>mdi-arrow-right</v-icon>Exámenes seleccionados
            </v-col>
        </v-row>
        <v-row dense>
            <v-col cols="12" sm="12" md="6">
                <v-card>
                    <v-card-title>
                        <v-btn v-show="items.length > 0" @click="addAll" hide-details dense
                            color="primary">Agregar todos
                        </v-btn>
                        <v-spacer></v-spacer>
                        <v-text-field style="width: 180px" clearable v-model="searchItems" outlined dense append-icon="mdi-magnify" label="Buscar"
                            hide-details></v-text-field>
                    </v-card-title>
                    <v-data-table :headers="headers" :items="items" :search="searchItems" dense disable-sort>
                        <template v-slot:item.actions="{ item }">
                            <v-btn style="width: 24px; height: 24px;" fab dark color="primary" @click="add(item)">
                                <v-icon small>mdi-plus</v-icon>
                            </v-btn>
                        </template>
                    </v-data-table>
                </v-card>
            </v-col>
            <v-col cols="12" sm="12" md="6">
                <v-card>
                    <v-card-title>
                        <v-btn v-show="itemsSelected.length > 0" @click="removeAll" hide-details dense
                            color="error">Remover todos</v-btn>
                        <v-spacer></v-spacer>
                        <v-text-field style="width: 180px" clearable v-model="searchItemsSelected" append-icon="mdi-magnify" label="Buscar" outlined dense
                            hide-details></v-text-field>
                    </v-card-title>
                    <v-data-table :headers="headers" :items="rawItemsSelected" :search="searchItemsSelected" dense disable-sort>
                        <template v-slot:item.actions="{ item }">
                            <v-btn style="width: 24px; height: 24px;" fab dark color="error" @click="remove(item)">
                                <v-icon small>mdi-minus</v-icon>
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
