<template>
    <main>
        <v-card>
            <v-card-title>
                <v-toolbar-title>Items-Examen(Pruebas)</v-toolbar-title>
                <v-divider class="mx-4" inset vertical></v-divider>
                <v-text-field v-model="searchValue" append-icon="mdi-magnify" label="Descripción" single-line
                    hide-details></v-text-field>
                <v-btn color="green darken-1" dark class="mb-2" @click="dialogItemPlantilla = true">
                    Registrar
                </v-btn>
            </v-card-title>
            <v-card-text class="pb-0">
                <v-data-table :headers="headers" :items="items" :loading="loading" class="elevation-1"
                    :search="searchValue" loading-text="Consultando items...">
                    <template v-slot:item.MinimoValorReferencial="{ item }">
                        <div v-if="item.TieneValorReferencial">{{ getValorReferencial(item) }}</div>
                        <ul type=”A” v-if="item.tiene_val_ref_det">
                            <li v-for="(vrd, i) in item.val_ref_det" :key=i v-text="formatRefDet(vrd)"></li>
                        </ul>
                    </template>
                    <template v-slot:item.TipoCampo="{ item }">
                        {{ getTipoCampo(item.TipoCampo) }}
                    </template>
                    <template v-slot:item.actions="{ item }">
                        <v-btn x-small outlined color="green darken-1" class="mr-2"
                            @click="editItem(item)">Actualizar</v-btn>
                    </template>
                </v-data-table>
                <formulario-item-plantilla :dialog.sync="dialogItemPlantilla" :action.sync="actionOfForm"
                    :item="item" />
            </v-card-text>
            <v-card-actions> </v-card-actions>
        </v-card>
    </main>
</template>

<script>
export default {
    data: () => ({
        loading: false,
        dialogItemPlantilla: false,
        items: [],
        searchValue: "",
        headers: [],
        actionOfForm: "crear",
        item: {},
    }),
    watch: {
        dialogItemPlantilla(val) {
            if (val === false) {
                this.cargarItems();
            }
        },
    },
    mounted() {
        this.cargarItems();
        this.headers = [
            {
                text: "Id",
                align: "start",
                sortable: false,
                value: "IdPrueba",
            },
            { text: "Descripción", value: "Descripcion" },
            { text: "Medida", value: "Medida" },
            { text: "Tipo de referencial", value: "TipoValorReferencial" },
            { text: "Valor referencial", value: "MinimoValorReferencial" },
            { text: "Tipo Campo", value: "TipoCampo" },
            { text: "Datos seleccionables", value: "DatosCombo" },
            { text: "Método", value: "Metodo" },
            { text: "Actions", value: "actions", sortable: false },
        ];
    },
    created() {
        this.$store.dispatch("is", "LA");
    },
    methods: {
        cargarItems() {
            axios
                .post(`/api/prueba`)
                .then(({ data }) => {
                    if (data.message == "OK") {
                        this.items = data.examenplantillas;
                    } else {
                        this.swalMessage(data.message);
                    }
                    this.loading = false;
                })
                .catch((error) => {
                    if (error.response) {
                        if (error.response.status === 401) {
                        }
                    } else if (error.request) {
                        // console.log(error.request);
                    } else {
                        // console.log("Error", error.message);
                    }
                    // console.log(error.config);
                });
        },
        getTipoCampo(tipoCampo) {
            switch (tipoCampo) {
                case "string":
                    return "Texto Corto";
                    break;
                case "combo":
                    return "Opciones";
                    break;
                case "number":
                    return "Numero";
                    break;

                default:
                    return "Texto Largo";

                    break;
            }
        },
        getValorReferencial(item) {
            let tipoValorReferencial = item.TipoValorReferencial;
            let _msg = "";
            switch (tipoValorReferencial) {
                case "rango":
                    _msg = `General: ${item.MinimoValorReferencial} A ${item.MaximoValorReferencial}`;
                    return _msg;
                    break;
                case "menorQue":
                    _msg = `General: < ${item.MaximoValorReferencial}`;
                    return _msg;
                    break;
                case "mayorQue":
                    _msg = `General: ${item.MinimoValorReferencial} <`;
                    return _msg;
                    break;

                default:
                    return "";
                    break;
            }
        },
        getDatosCombo(array) {
            let resultado = "";
            if (array) {
                for (let index = 0; index < array.length; index++) {
                    resultado += `${array[index]},`;
                }
                return resultado;
            }
        },
        editItem(item) {
            this.actionOfForm = "editar";
            this.item = item;
            this.dialogItemPlantilla = true;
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
