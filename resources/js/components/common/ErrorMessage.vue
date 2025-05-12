<template>
    <div class="v-text-field__details" v-if="message">
        <div class="v-messages theme--light error--text" role="alert">
            <div class="v-messages__wrapper">
                <div class="v-messages__message">{{ message }}</div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    props: {
        message: { type: String },
    },
};
</script>

<style>
</style>
