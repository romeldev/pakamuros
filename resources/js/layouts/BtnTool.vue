<template>
    <v-btn 
        fab
        dark
        :color="color"
        @click="$emit('click')"
        :title="title"
        :elevation="isSmall ? 6 : 0"
        :style="{
            width: isSmall ? '28px' : '38px',
            height: isSmall ? '28px' : '38px',
        }"
    >
            <span class="white--text" :style="{ fontSize: isSmall ? '12px' : '18px' }">
                <b>{{ label }}</b>
            </span>
    </v-btn>
</template>

<script>
export default {
    props: {
        label: {
            type: String,
        },
        title: {
            type: String,
        },
        color: {
            type: String,
        },
    },

    data() {
        return {
        }
    },

    computed: {
        isSmall() {
            return this.$vuetify.breakpoint.xsOnly;
        }
    },
}
</script>