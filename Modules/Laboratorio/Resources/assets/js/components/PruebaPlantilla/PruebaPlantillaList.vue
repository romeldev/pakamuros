<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter v-model="form.seeMore" :iconTag="icon" :textTag="title" @click:search="getData()"
                @click:clean="clearForm()" filter clearable :crud="$can(permissions, 'A')"
                @click:create="$emit('click:crud')">
                <template #body.append>
                    <v-col cols="12" md="4">
                        <v-text-field label="Nombre | Código" v-model="form.Search" hide-details dense outlined clearable
                            @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="3">
                        <v-autocomplete label="Examen" :menu-props="{ maxWidth: 600, }" v-model="form.IdExamenPlantilla" 
                            :items="meta.examenes" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()" />
                    </v-col>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" autoSearch queryActions
                :filters="form">
                <template #MinimoValorReferencial="{ item }">
                    <div v-if="item.TieneValorReferencial">{{ getValorReferencial(item) }}</div>
                    <ul type=”A” v-if="item.TieneValRefDet">
                        <li v-for="(vrd, i) in item.ValRefDet" :key=i v-text="formatRefDet(vrd)"></li>
                    </ul>
                </template>
                <template #DatosCombo="{ item }">
                    <v-chip v-for="(row, index) in item.DatosCombo" :key="index" class="mr-2" color="primary" x-small
                        outlined>
                        {{ row }}
                    </v-chip>
                </template>
                <template #EnUso="{ item }">
                    <v-chip :color="item.EnUso ? 'primary' : 'error'" x-small>
                        {{ item.EnUso ? 'Si' : 'No' }}
                    </v-chip>
                </template>
                <template #Estado="{ item }">
                    <v-chip :color="item.Estado ? 'primary' : 'error'" x-small>
                        {{ item.Estado ? 'ACTIVO' : 'INACTIVO' }}
                    </v-chip>
                </template>
                <template #ExamenesPlantillas="{ item }">
                    <template v-if="item.ExamenesPlantillas.length > 0">
                        <v-tooltip bottom v-for="(row, index) in item.ExamenesPlantillas" :key="index">
                            <template v-slot:activator="{ on, attrs }">
                                <v-chip class="mr-2" x-small outlined v-bind="attrs" v-on="on" >
                                {{ truncateText(row, 30) }}
                                </v-chip>
                            </template>
                            <span v-if="row.length > 30">{{ row }}</span>
                        </v-tooltip>
                    </template>
                    <template else></template>
                </template>
                <template #actions="{ item }">
                    <CDataActionsDial @click="$emit('click:crud', $event, item)" hiddeDelete
                        :permissions="permissions" />
                </template>
            </CDataTable>
        </v-card-text>
    </v-card>

</template>

<script>
export default {
    data: () => ({
        permissions: 'LabPlantillas',
        title: "PRUEBAS DE LABORATORIO",
        icon: "mdi-test-tube",
        apiUrl: "/lab/plantilla/prueba",
        meta: {},
        form: new Form({
            seeMore: true,
            Search: null,
            IdExamenPlantilla: null,
        }),
        headers: [
            // { text: "Id", value: "IdPruebaPlantilla" },
            { text: "Código CPMS", value: "CodigoInterno", align: 'center' },
            { text: "Descripción", value: "Descripcion", align: 'center' },
            { text: "Medida", value: "Medida", align: 'center' },
            { text: "T. de referencial", value: "TipoValorReferencial", align: 'center' },
            { text: "Valor referencial", value: "MinimoValorReferencial", align: 'center' },
            { text: "Tipo Campo", value: "TipoCampoText", align: 'center' },
            { text: "Datos seleccionables", value: "DatosCombo", align: 'center' },
            { text: "Método", value: "Metodo", align: 'center' },
            { text: "En Uso", value: "EnUso", align: 'center' },
            { text: "Estado", value: "Estado", align: 'center' },
            { text: "Exámenes Plantillas", value: "ExamenesPlantillas", align: 'center' },
            { text: "Acciones", value: "actions", align: 'center' },
        ]
    }),
    mounted() {
        this.getMeta();
    },
    methods: {
        getData(reset = true) {
            this.$nextTick(() => {
                this.$refs.dataTable.getRecords(reset)
            });
        },
        clearForm() {
            this.form.reset();
            this.$refs.dataTable.clearFilters();
            this.getData();
        },
        async getMeta() {
            try {
                let params = { service: 'getMetaListPruebaPlantilla' };
                let { data } = await axios.get('/laboratorio/common', { params })
                this.meta = data;
            } catch (error) {
                this.$toast2('error', error)
            }
        },
        truncateText(text, maxLength) {
            if (!text) return '';
            if (text.length <= maxLength) return text;
            return text.substring(0, maxLength) + '...';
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
    },

}
</script>

<style></style>
