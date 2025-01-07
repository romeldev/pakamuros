<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter :iconTag="icon" :textTag="title" @click:search="getData()" @click:clean="clearForm()" filter
                clearable @click:create="$emit('click:crud')" :crud="$can(permissions, 'A')">
                <template #body.append>
                    <v-col cols="12" md="2">
                        <v-text-field label="Nombre" v-model="form.descripcion" hide-details dense outlined clearable
                            @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Codigo SISMED" v-model="form.codigoSISMED" hide-details dense outlined
                            clearable @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="1">
                        <VCheckbox3 v-model="form.idEstado" valueTrue="1" valueFalse="0" label="ESTADO"
                            @keydown.enter="getData()"></VCheckbox3>
                    </v-col>
                    <v-col cols="12" md="1">
                        <VCheckbox3 v-model="form.esFarmacia" valueTrue="1" valueFalse="0" label="ES FARMACIA"
                            @keydown.enter="getData()"></VCheckbox3>
                    </v-col>
                    <v-spacer></v-spacer>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headersComp" autoSearch queryActions
                :filters="form">

                <template slot="TipoConcepto" slot-scope="{ item }">
                    {{ item.TipoConcepto | capitalize }}
                </template>
                <template slot="Insumo" slot-scope="{ item }">
                    ({{ item.Codigo }}) - {{ item.Insumo | capitalize }}
                </template>
                <template #Estado="{ item }">
                    <v-chip :color="item.EstadoColor" label outlined small>{{ item.Estado }}</v-chip>
                </template>
                <template #EsFarmacia="{ item }">
                    <v-chip :color="item.EsFarmacia ? 'primary' : 'secondary'" label outlined small>{{ item.EsFarmacia ? 'SI' : 'NO' }}</v-chip>
                </template>
                <template #actions="{ item }">
                    <CDataActionsDial @click="$emit('click:crud', $event, item)" :permissions="permissions">
                    </CDataActionsDial>
                </template>
            </CDataTable>
            <CPrintTicket ref="PrintTicket" />
            <CModalFarmInsumo ref="seleccionfarmref" @selected="selectedInsumo($event)">
            </CModalFarmInsumo>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState, mapActions } from "vuex";
export default {
    data: () => ({
        apiUrl: "/farmacia/almacen",
        title: "Farmacias",
        icon: "img-farmacia",
        permissions: "FarmAlmacen",
        form: new Form({
            descripcion: null,
            codigoSISMED: null,
            idEstado: null,
            esFarmacia: null,
        }),
        meta: [],
        headers: [
            { text: 'Código', value: 'IdAlmacen' },
            { text: 'Nombre', value: 'Descripcion' },
            { text: 'TipoLocal', value: 'TipoLocal' },
            { text: 'TipoSuministro', value: 'TipoSuministro' },
            { text: 'CódigoSISMED', value: 'CodigoSISMED' },
            { text: 'Días Reg.', value: 'RegenerarDiasText' },
            { text: 'Hora Reg.', value: 'RegenerarHora' },
            { text: 'Estado Reg.', value: 'RegenerarEstadoText' },
            { text: 'Estado', value: 'Estado' },
            { text: 'Es Farmacia', value: 'EsFarmacia' },
            { text: '', value: 'actions', width: '2rem' },
        ],
    }),
    computed: {
        headersComp() {
            let headers = this.headers;
            return headers;
        },
    },
    created() {
        // this.getResources();
    },
    methods: {
        ...mapActions({
            fetchCommon: "farmacia/maestras/FETCH_TO_COMMON",
        }),
        clearForm() {
            this.form.reset();
            this.getData();
        },
        getData(reset = true) {
            this.$nextTick(() => {
                this.$refs.dataTable.getRecords(reset)
            });
        },
        async getResources() {
            try {
                this.form.busy = true;
                let { data } = await this.fetchCommon('getMetaDependenciaForm');
                this.meta = data;
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        print(formato) {
            let params = QueryString.stringify(this.form.data());
            let url = `${this.apiUrl}/export/${formato}?${params}`;
            if (formato === 'pdf') {
                this.$refs.PrintTicket.open(url);
            } else {
                window.open(url, '_blank');
            }
        },
        selectedInsumo(event) {
            this.form.codigo = event.Codigo;
        },
    },
};
</script>
<style scoped>
.fix-check-lbl>>>label {
    margin-bottom: 0px !important;
}
</style>
