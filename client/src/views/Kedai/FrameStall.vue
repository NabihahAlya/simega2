<script setup>
  import IconClock from './IconClock.vue';
  import IconLocation from './IconLocation.vue';
  import IconPen from './IconPen.vue';
</script>

<template>
  <div class="container">
    <div class="line"></div>
    <div class="container-kedai">
      <div class="container-image">
        <img src="@/assets/lambo.jpg" alt="KedaiImage" class="image"/>
      </div>
      <div class="data">
        <div class="title-frame">Kedai Sebastien</div>
        <div class="location">
          <div class="location-icon">
            <IconLocation />
          </div>
          <div class="location-text">
            <p>-7.9732172, 112.6342628</p>
            <p>Jl. Jenderal Basuki Rahmat Gg. 8 No.92, Oro-oro Dowo, Kec. Klojen, Kota Malang, Jawa Timur 65119</p>
          </div>
        </div>
        <div class="shift">
          <div class="shift-icon">
            <IconClock />
          </div>
          <div class="shift-text">
            <div class="shift-data">Shift 1: 07:00 - 12:00</div>
            <div class="shift-data">Shift 2: 12:00 - 17:00</div>
            <div class="shift-data">Shift 3: 17:00 - 22:00</div>
          </div>
          <div class="edit-icon">
            <IconPen />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
  .container {
    width: 100%;
    margin-top: 10px;
    margin-bottom: 10px;
    display: flex;
    justify-content: space-evenly;
  }

  .line {
    background-color: #EBE0FF;
    width: 1%;
  }

  .container-kedai {
    background-color: #EBE0FF;
    width: 90%;
    height: 100%;
    position: relative;
    display: flex;
    padding: 10px;
    border-radius: 10px;
  }

  .container-image {
    width: 151px;
    height: 170px;
    overflow: hidden;
  }

  .image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 10px;
  }

  .data{
    text-align: center;
    width: 100%;
  }

  .title-frame {
    color: #382F65;
    font-weight: bolder;
    font-size: 14px;
  }

  .location, .shift {
    display: flex;
    margin-left: 5px;
  }

  .location-text, .shift-text {
    margin-left: 13px;
    color: black;
    font-size: 12px;
    text-align: left;
  }
  .shift-data {
    text-align: left;
    color: white;
    background-color: #7152AD;
    padding: 1px 10px;
    border-radius: 10px;
    margin-bottom: 5px;
  }
  .edit-icon{
    position: absolute;
    bottom: 10px;
    right: 10px;
    padding: 2px;
    width: auto;
  }

  @media (max-width: 768px) {

    .container {
      width: 100%;
      margin-top: 10px;
      margin-bottom: 10px;
      display: flex;
      justify-content: space-evenly;
    }

    .line {
      background-color: #EBE0FF;
      width: 1%;
    }

    .container-kedai {
      background-color: #EBE0FF;
      width: 90%;
      height: 100%;
      position: relative;
      display: flex;
      padding: 10px;
      border-radius: 20px;
    }

    .container-image {
      width: 151px;
      height: 170px;
      overflow: hidden;
    }

    .image {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 10px;
    }

    .data{
      text-align: center;
      width: 100%;
    }

    .title-frame {
      color: #382F65;
      font-weight: bolder;
      font-size: 14px;
    }

    .location, .shift {
      display: flex;
      margin-left: 5px;
    }

    .location-text, .shift-text {
      margin-left: 13px;
      color: black;
      font-size: 12px;
      text-align: left;
    }
    .shift-data {
      text-align: left;
      color: white;
      background-color: #7152AD;
      padding: 1px 10px;
      border-radius: 10px;
      margin-bottom: 5px;
    }
    .edit-icon{
      position: absolute;
      bottom: 10px;
      right: 10px;
      padding: 2px;
      width: auto;
    }
  }
</style>
