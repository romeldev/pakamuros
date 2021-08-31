<template>
    <div class="card mb-0 pt-2 pt-md-0">
        <div class="card-header bg-info">
            <h3 class="my-0">CONSULTA DE PRODUCCIÓN DE LABORATORIO POR SERVICIO</h3>
        </div>
        <div class="card mb-0">
                <div class="card-body">
                    <simple-data-table :applyCustomer="true" :resource="resource">
                        <tr slot="heading">
                            <th class="">#</th>
                            <th class="">Promotor</th>
                            <th class="">Serie-Numero</th>
                            <th class="">Fecha de Emision</th>
                            <th class="">Estado</th>
                            <th class="">Establecimiento</th>
                            <th class="">Monto</th>
                        <tr>
                        <tr slot-scope="{ index, row }">
                            <td>{{ index }}</td>
                            <td>{{ row.promoter.name }}</td>
                            <td>{{ row.serie_numero }}</td>
                            <td>{{ row.date_of_issue }}</td>
                            <td>{{ row.state_type_description }}</td>
                            <td>{{ row.establishment.description }}</td>
                            <td>{{ `${row.currency_type.symbol} ${row.total}` }}</td>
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
