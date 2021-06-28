<template >
  <div id="app">
    <Menu />
    <router-view></router-view>
    <Footer />
  </div>
</template>

<script>
import Footer from "@/components/Footer.vue";
import Menu from "@/components/NavBar.vue";
export default {
  name: "App",
  components: {
    Footer,
    Menu,
  },
};
</script>

<style>
#app {
  font-family: Cambria, Cochin, Georgia, Times, "Times New Roman", serif;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
  text-align: center;
  color: #2c3e50;
  margin-top: 10px;
}
</style>
