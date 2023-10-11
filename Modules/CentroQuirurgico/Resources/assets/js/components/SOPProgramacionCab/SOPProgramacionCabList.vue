<template>
    <v-card elevation="0" class="mt-2">
        <v-card>
            <v-card-title>
                <v-row dense justify="space-between">
                    <v-col cols="12" md="8">
                        <v-dialog ref="dialog" v-model="dateModal" :return-value.sync="form.date" persistent width="290px">
                            <template v-slot:activator="{ on, attrs }">
                                <v-text-field v-model="form.date" dense hide-details prepend-icon="mdi-calendar" readonly
                                    v-bind="attrs" v-on="on" clearable placeholder="MES" @click:clear="getRecords(true)">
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
                    </v-col>
                    <v-col cols="12" md="4" class="justify-content-end">
                        <v-btn small color="primary" @click="$emit('click:crud')">+NUEVO</v-btn>
                    </v-col>
                </v-row>
            </v-card-title>
            <v-card-text>
                <v-list shaped dense>
                    <v-list-item-group color="primary">
                        <v-list-item v-for="item in records" :key="item.id" @click="selectedCab(item)"
                            :to="{ name: 'CQ.programacionSOP', params: { id: item.id } }" router exact>
                            <v-list-item-content>
                                <v-list-item-title>{{ item.fecha_fmt }}</v-list-item-title>
                            </v-list-item-content>
                            <v-list-item-action>
                                <v-btn small color="primary" @click="$emit('click:crud', 'edit', item)" icon>
                                    <v-icon>mdi-pencil</v-icon>
                                </v-btn>
                            </v-list-item-action>
                        </v-list-item>
                    </v-list-item-group>
                </v-list>
            </v-card-text>
        </v-card>
    </v-card>
</template>

<script>
import { mapMutations } from 'vuex';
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
        firstSearch: true,
        form: new Form({
            date: new Date().toISOString().substr(0, 7),
        }),
    }),
    mounted() {
        this.getRecords();
    },
    methods: {
        ...mapMutations({
            setCab: "cqx/sopp/setCab"
        }),
        async getRecords(clear = false) {
            let url = this.apiUrl;
            if (!clear && this.form.date) url += "?fecha=" + this.form.date;
            const { data } = await this.form.get(url);
            this.records = data;
            let index = 0;
            let id = this.$route.params.id;
            if (this.firstSearch && data.length) {
                if (id) index = data.findIndex((item) => item.id == id);
                else
                    index = data.findIndex((item) => item.fecha == this.form.date);
                if (index == -1) index = 0;
                this.selectedCab(data[index]);
            }
            this.firstSearch = false;
        },
        selectedCab(item) {
            this.$emit('click:row', item);
            this.setCab(item);
        },
    },
};
</script>
<style scoped>
/* selected row */
tr.selected>td {
    background-color: #a6caf8 !important;
}
</style>
