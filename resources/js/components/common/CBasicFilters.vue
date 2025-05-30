
<template>
    <div class="row">
        <div class="col-md-12 col-lg-12 col-xl-12">
            <fieldset class="border-none">
                <legend class="full-width">
                    <div class="row justify-content-between">
                        <div class="col-md-8">
                            <div class="form-group my-0">
                                <v-chip label outlined small>
                                    <v-icon v-if="$isIcon(icon)" small>{{ icon }}</v-icon>
                                    <img v-else :src="$imgIcon(icon)" width="24" height="24" />
                                    <slot name="title"></slot>
                                </v-chip>
                                <!-- <label class="control-label font-custom">
                                    <strong>Filtros de busqueda </strong>
                                </label> -->
                                <!-- <v-btn text small class="font-weight-bold font-custom control-label"
                                    :color="isVisible ? 'error' : 'primary'"
                                    @click="toggleVisibility"
                                    dark>

                                    <strong>{{ isVisible ? '- ' : '+ ' }}</strong>Filtros
                                </v-btn> -->
                                <template v-if="filtros">
                                    <template v-if="!see_more">
                                    <v-btn text small color="primary" class="font-weight-bold font-custom control-label" @click="clickSeeMore"><strong>
                                            + Filtros</strong></v-btn>
                                </template>
                                <template v-else>
                                    <v-btn text small color="error" class="font-weight-bold font-custom control-label" @click="clickSeeMore"><strong>
                                            - Filtros</strong></v-btn>
                                </template>
                                </template>
                            </div>
                        </div>
                        <div class="col-md-4 text-right" v-if="create">
                            <slot name="optButtons">
                                <v-btn small color="primary" @click="$emit('crudClicked', { action: 'create' })">
                                    <v-icon left> mdi-plus-thick </v-icon>
                                    Nuevo
                                </v-btn>
                            </slot>
                        </div>

                        <template v-if="pdf || excel ? donwload : false">
                            <div class="col-md-2 col-3 col-sm-2 text-right">
                                <slot name="downloads">
                                    <template>
                                        <v-btn small dark color="error" v-if="pdf" @click.prevent="clickDownload('pdf')"
                                            :loading="loading_submit"><v-icon left> mdi-file-pdf-box </v-icon>Exportar</v-btn>
                                        <v-btn small color="#107D42" dark v-if="excel" @click.prevent="clickDownload('excel')"
                                            :loading="loading_submit"><v-icon left> mdi-microsoft-excel </v-icon>Exportar</v-btn>
                                    </template>
                                </slot>
                            </div>
                        </template>
                    </div>
                </legend>
                <div class="row" v-if="see_more">
                    <slot name="filters" :meta="meta"></slot>
                    <template v-if="dateFilters">
                        <slot name="datefilters">
                            <div class="col-md-3 col-lg-2">
                                <v-select v-model="form.period" :items="periods" @change="changePeriod" label="Periodo"
                                    hide-details dense outlined></v-select>
                            </div>
                            <template v-if="form.period === 'month' || form.period === 'between_months'">
                                <div class="col-md-4 col-lg-2">
                                    <v-text-field v-model="form.month_start" type="month" @change="changeDisabledMonths"
                                        value-format="yyyy-MM" format="MM/yyyy" label="Mes de" hide-details dense
                                        outlined></v-text-field>
                                </div>
                            </template>
                            <template v-if="form.period === 'between_months'">
                                <div class="col-md-4 col-lg-2">
                                    <v-text-field v-model="form.month_end" type="month" value-format="yyyy-MM" format="MM/yyyy"
                                        label="Mes al" hide-details dense outlined></v-text-field>
                                </div>
                            </template>
                            <template v-if="form.period === 'date' || form.period === 'between_dates'">
                                <div class="col-md-4 col-lg-2">
                                    <v-text-field v-model="form.date_start" type="date" @change="changeDisabledDates"
                                        value-format="yyyy-MM-dd" format="dd/MM/yyyy" label="Fecha Inicio" hide-details dense
                                        outlined></v-text-field>
                                </div>
                            </template>
                            <template v-if="form.period === 'between_dates'">
                                <div class="col-md-4 col-lg-2">
                                    <v-text-field v-model="form.date_end" type="date" :picker-options="pickerOptionsDates"
                                        value-format="yyyy-MM-dd" format="dd/MM/yyyy" label="Fecha Fin" hide-details dense
                                        outlined></v-text-field>
                                </div>
                            </template>
                        </slot>
                    </template>
                    <div class="col-md-1 col-2 col-sm-1 col-lg-1 text-left">
                        <v-btn color="primary" fab small @click.prevent="$emit('clicked')" :loading="loading_submit">
                            <v-icon> mdi-magnify </v-icon>
                        </v-btn>
                    </div>
                </div>
            </fieldset>
        </div>
    </div>
</template>

<script>
export default {
    props: {
        form: { type: Object, required: true },
        dateFilters: { type: Boolean, default: true },
        donwload: { type: Boolean, default: false },
        excel: { type: Boolean, default: true },
        pdf: { type: Boolean, default: true },
        create: { type: Boolean, default: false },
        resource: { type: String, required: true },
        icon: { type: String, default: "mdi-label" },
        filtros: { type: Boolean, default: false, },
    },
    data: () => ({
        see_more: true,
        loading_submit: false,
        meta: new Array(),
        records: new Array(),
        periods: [
            { value: "month", text: "Por mes" },
            { value: "between_months", text: "Entre meses" },
            { value: "date", text: "Por fecha" },
            { value: "between_dates", text: "Entre fechas" },
        ],
        pickerOptionsDates: {
            disabledDate: (time) => {
                time = Moment(time).format("YYYY-MM-DD");
                return this.form.date_start > time;
            },
        },
    }),
    async mounted() {
        await this.fetchResources();
    },
    methods: {
        clickSeeMore() {
            this.see_more = this.see_more ? false : true;
        },
        clickDownload(type) {
            let query = QueryString.stringify({
                ...this.form,
            });
            window.open(`/${this.resource}/${type}/?${query}`, "_blank");
        },
        changeDisabledDates() {
            if (this.form.date_end < this.form.date_start) {
                this.form.date_end = this.form.date_start;
            }
            // this.loadAll();
        },
        changeDisabledMonths() {
            if (this.form.month_end < this.form.month_start) {
                this.form.month_end = this.form.month_start;
            }
            // this.loadAll();
        },
        changePeriod() {
            if (this.form.period === "month") {
                this.form.month_start = Moment().format("YYYY-MM");
                this.form.month_end = Moment().format("YYYY-MM");
            }
            if (this.form.period === "between_months") {
                this.form.month_start = Moment().startOf("year").format("YYYY-MM"); //'2019-01';
                this.form.month_end = Moment().endOf("year").format("YYYY-MM");
            }
            if (this.form.period === "date") {
                this.form.date_start = Moment().format("YYYY-MM-DD");
                this.form.date_end = Moment().format("YYYY-MM-DD");
            }
            if (this.form.period === "between_dates") {
                this.form.date_start = Moment().startOf("month").format("YYYY-MM-DD");
                this.form.date_end = Moment().endOf("month").format("YYYY-MM-DD");
            }
            // this.loadAll();
        },
        async fetchResources() {
            try {
                let { data } = await axios.get(`/${this.resource}/filter`);
                this.meta = data;
            } catch (error) {
                this.$store.dispatch("SHOW_ERROR", error)
            }
        }
    },
};
</script>

<style></style>
