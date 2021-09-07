<template>
    <div class="card mb-0 pt-2 pt-md-0">
        <div class="card-header bg-info">
            <h3 class="my-0">CONSULTA DE PRODUCCIÓN DE LABORATORIO POR SERVICIO</h3>
        </div>
        <div class="card mb-0">
                <div class="card-body">
                    <simple-data-table :applyCustomer="true" :resource="resource">
                        <tr slot="heading">
                            <th width="30%">Tip. Servicio</th>
                            <th width="30%">Servicio</th>
                            <th width="30%">Examen</th>
                            <th width="10%">Cantidad</th>
                        <tr>
                        <tr slot-scope="{ index, row }" :key="index">
                            <td>{{ row.tipo_servicio }}</td>
                            <td>{{ row.servicio }}</td>
                            <td>{{ row.examen }}</td>
                            <td>{{ row.cant}}</td>
                        </tr>

                    </simple-data-table>


                </div>
        </div>
        <!--
        <document-options :showDialog.sync="showDialogOptions"
                          :recordId="recordId"
                          :showClose="true"
                          :configuration="configuration"
        ></document-options>-->
    </div>
</template>

<script>

    import SimpleDataTable from '../../components/SimpleDataTable.vue'
    export default {
        props: ['configuration'],
        components: {SimpleDataTable},
        data() {
            return {
                showDialogOptions: false,
                recordId: null,
                resource: 'laboratorio/reports/produccion/servicio',
                form: {},
                columns: {
                    guides: {
                        title: 'Guias',
                        visible: false
                    },
                    options: {
                        title: 'Opciones',
                        visible: false
                    },
                }

            }
        },
        async created() {
        },
        methods: {
            clickOptions(recordId = null) {
                this.recordId = recordId
                this.showDialogOptions = true
            },

        }
    }
</script>
