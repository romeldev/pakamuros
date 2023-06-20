<template>
    <v-card elevation="0" class="mt-2">
        <v-row>
            <v-col cols="3">
                <v-simple-table height="300px">
                    <template v-slot:default>
                        <thead>
                            <tr>
                                <th class="d-flex justify-space-between">
                                    <v-dialog ref="dialog" v-model="dateModal" :return-value.sync="form.date" persistent
                                        width="290px">
                                        <template v-slot:activator="{ on, attrs }">
                                            <v-text-field v-model="form.date" dense hide-details prepend-icon="mdi-calendar"
                                                readonly v-bind="attrs" v-on="on" clearable placeholder="MES">
                                            </v-text-field>
                                        </template>
                                        <v-date-picker v-model="form.date" type="month" scrollable @change="getRecords()">
                                            <v-spacer></v-spacer>
                                            <v-btn text color="primary" @click="dateModal = false">
                                                Cancel
                                            </v-btn>
                                            <v-btn text color="primary" @click="$refs.dialog.save(form.date)">
                                                OK
                                            </v-btn>
                                        </v-date-picker>
                                    </v-dialog>
                                    <v-btn small color="primary" @click="$emit('click:crud')">+NUEVO</v-btn>
                                </th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="item in records" :key="item.name">
                                <td>{{ item.fecha }}</td>
                                <td></td>
                            </tr>
                        </tbody>
                    </template>
                </v-simple-table>
            </v-col>
        </v-row>
    </v-card>
</template>

<script>
export default {
    props: {
        permissions: {
            type: String,
            default: "PCM",
        },
    },
    data: () => ({
        apiUrl: "/cqx/sop/programacion-cab",
        records: [],
        dateModal: false,
        form: new Form({
            date: new Date().toISOString().substr(0, 7),
        }),
    }),
    mounted() {
        this.getRecords();
    },
    methods: {
        async getRecords() {
            const { data } = await this.form.get(this.apiUrl);
            console.log(data);
            this.records = data;
        },
    },
};
</script>
