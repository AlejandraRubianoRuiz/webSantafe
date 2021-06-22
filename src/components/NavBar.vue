<template>
  <div id="menu">
    <b-navbar toggleable="lg" type="dark" variant="ligth">
      <b-navbar-brand>
        <img src="../assets/logo_wbg.png" alt="logo_DC" id="logo_DC"
      /></b-navbar-brand>
      <b-navbar-toggle target="nav-collapse"></b-navbar-toggle>
      <b-collapse id="nav-collapse" is-nav>
        <b-navbar-nav>
          <!--<b-nav-item href="">Servicios</b-nav-item>
          <b-nav-item href="#" disabled>Disabled</b-nav-item>-->
          <b-nav-item>
            <router-link to="/">
            <b-icon icon="house-door-fill" scale="1" variant="danger"></b-icon>  Inicio 
            </router-link>|
            </b-nav-item
          >
          <b-nav-item
            ><router-link to="/Nosotros">Nosotros </router-link>|</b-nav-item
          >
          <b-nav-item
            ><router-link to="/Servicios">Servicios </router-link>|</b-nav-item
          >
          <b-nav-item>
            <router-link to="/Cotizar">Cotizar </router-link>|</b-nav-item
          >
          <b-nav-item
            ><router-link to="/Contacto">Contacto </router-link>|</b-nav-item
          >
        </b-navbar-nav>
      </b-collapse>
    </b-navbar>
    <!--<router-link to="/Servicios"> Servicios |</router-link>-->
  </div>
</template>
<script>
export default {};
</script>
<style>
#logo_DC {
  width: 117px;
  height: 37px;
}
#menu {
  margin-left: 10px;
  margin-right: 10px;
  margin-bottom: 10px;
  font-size: 17px;
  font-family: Cambria, Cochin, Georgia, Times, "Times New Roman", serif;
  border: solid 1.5px gray;
  border-radius: 8px;
  background-color: #b1afae;
}

#menu a {
  color: black;
  text-decoration: none;
}

#menu a.router-link-exact-active {
  color: #ed1c24;
}
</style>