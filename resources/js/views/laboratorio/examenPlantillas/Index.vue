<template>
    <main>
        <v-container>
            <v-card-title>
                <v-text-field v-model="searchValue" append-icon="mdi-magnify" label="Ingrese el nombre a buscar"
                    single-line hide-details></v-text-field>
            </v-card-title>
            <v-data-table :headers="headers" :items="desserts" :search="searchValue" sort-by="calories"
                class="elevation-1">
                <template v-slot:top>
                    <v-toolbar flat>
                        <v-toolbar-title>Exámenes</v-toolbar-title>
                        <v-divider class="mx-4" inset vertical></v-divider>
                        <v-spacer></v-spacer>
                        <v-btn class="mx-4 mb-2" color="blue-grey darken-4" dark v-if="true" @click="storeItem(false)">
                            Registrar Plantilla
                        </v-btn>
                        <v-btn class="mx-4 mb-2" color="primary" dark @click="storeItem()">
                            Registrar Examen
                        </v-btn>
                        <!-- <v-btn color="green darken-1" dark class="mb-2" @click="dialogItemPlantilla = true">
                            Registrar Prueba
                        </v-btn>
                        <formulario-item-plantilla :dialog.sync="dialogItemPlantilla" /> -->
                        <v-btn color="success" class="mb-2" @click="$refs.pruebaPlantillaForm.openForm()">
                            Registrar Prueba
                        </v-btn>
                        <PruebaPlantillaForm ref="pruebaPlantillaForm"></PruebaPlantillaForm>
                    </v-toolbar>
                </template>
                <template v-slot:item.Estado="{ item }">
                    <v-chip class="ma-2 py-0 my-0" :color="item.Estado === 'Activo' ? 'green darken-1' : 'error'" label
                        x-small dark text-color="white">
                        {{ item.Estado }}
                    </v-chip>
                </template>
                <template v-slot:item.items="{ item }">
                    <v-icon small color="green darken-1" v-if="item.child" class="mr-2" @click="
                        showItemsPlantillaModal(
                            'Editar',
                            item.IdExamenPlantilla,
                            item.Descripcion
                        )
                        ">
                        mdi-test-tube
                    </v-icon>
                    <v-icon small v-if="item.child" color="green darken-1" @click="
                        showItemsPlantillaModal(
                            'Listar',
                            item.IdExamenPlantilla,
                            item.Descripcion
                        )
                        ">mdi-eye</v-icon>
                </template>
                <template v-slot:item.actions="{ item }">
                    <v-btn x-small outlined color="green darken-1" class="mr-2" @click="editItem(item)">Actualizar</v-btn>
                </template>
                <template v-slot:no-data>
                    <v-btn color="primary" @click="initialize()"> Reset </v-btn>
                </template>
            </v-data-table>
            <modal-items-examen-plantilla :title="modalTitle" :showModal.sync="dialogoBusquedaItem"
                :searchType="tipoBusqueda" :searchParam.sync="paramBusDiag"
                :return.sync="itemsPlantilla"></modal-items-examen-plantilla>
            <form-examen :dialog.sync="dialogFormExamen" :action.sync="actionOfForm" :child.sync="child" :item="item"
                :return.sync="returnExam" />
        </v-container>
    </main>
</template>

<script>
import FormExamen from "./FormExamen.vue";
import PruebaPlantillaForm from "@moduleLab/components/PruebaPlantilla/PruebaPlantillaForm.vue";
export default {
    components: {
        FormExamen,
        PruebaPlantillaForm
    },
    data: () => ({
        searchValue: "",
        dialogItemPlantilla: false,
        dialogFormExamen: false,
        child: true,
        returnExam: false,
        actionOfForm: "crear",
        item: {},
        modalTitle: "",
        dialogoBusquedaItem: false,
        loading: false,
        headers: [],
        desserts: [],
        itemsPlantilla: [],
        areasLaboratorio: [],
        tipoBusqueda: "",
        paramBusDiag: "",
    }),

    computed: {},

    watch: {
        returnExam(val) {
            if (val === true) {
                this.initialize();
            }
        },
        dialogoBusquedaItem(val) {
            if (!val) {
                this.getExamenPlantillas();
            }
        },
    },

    created() {
        this.$store.dispatch("is", "LA");
        this.initialize();
    },
    mounted() {
        /*Echo.join("laboratorio")
          .here((users) => ((console.log('here')),console.log(users)))
          .joining((user) => ((console.log('joining')),console.log(user)))
          .leaving(
            (user) => ((console.log('leaving')),console.log(user))
          );*/
    },
    methods: {
        initialize() {
            this.getExamenPlantillas();
            this.headers = [
                {
                    text: "ID",
                    align: "start",
                    sortable: false,
                    value: "IdExamenPlantilla",
                },
                { text: "CPT", value: "codigo" },
                { text: "Descripción", value: "Descripcion" },
                { text: "Estado", value: "Estado" },
                { text: "Area", value: "Nombre" },
                { text: "N° de items", value: "pruebas_count" },
                { text: "Fecha y hora de creación", value: "FechaCreacion" },
                { text: "Items", value: "items", sortable: false },
                { text: "Acciones", value: "actions", sortable: false },
            ];
        },
        getExamenPlantillas() {
            axios.post("/api/examen-plantillas").then(({ data }) => {
                this.desserts = data.examenplantillas;
                this.loading = false;
            });
        },
        showItemsPlantillaModal(tipo, param, title) {
            this.tipoBusqueda = tipo;
            this.paramBusDiag = param;
            this.modalTitle = title;
            this.dialogoBusquedaItem = true;
        },
        editItem(item) {
            this.actionOfForm = "editar";
            let _plant = item.parents_id;
            let _new = [];
            _plant.forEach((element) => {
                if (element.parent_id) {
                    _new.push(element.parent_id);
                } else {
                    _new.push(element);
                }
            });
            item.parents_id = _new;
            this.item = item;
            this.dialogFormExamen = true;
        },
        storeItem(child = true) {
            //this.actionOfForm = "crear";
            this.child = child;
            this.dialogFormExamen = true;
        },
        swalMessage(message, title = "Advertencia!", icon = "warning") {
            Swal.fire({
                title: title,
                text: message,
                icon: icon,
                confirmButtonText: "OK",
            });
        },
    },
};
</script>

<style></style>
