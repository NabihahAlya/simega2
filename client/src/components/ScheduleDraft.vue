<script>
import dayjs from 'dayjs'
import 'dayjs/locale/id'
import isoweek from 'dayjs/plugin/isoWeek'
dayjs.extend(isoweek)
dayjs.locale('id') 
export default {
  name: 'ScheduleCardMobile',
  props: {
    shiftDate: {
      type: String, 
      required: true,
    },
    scheduleData: {
      type: Array,
      required: true,
    },
  },
  data() {
    return {
    }
  },
  computed: {
    dayLabel() {
      const date = dayjs(this.shiftDate)
      return date.format('dddd, DD MMMM YYYY')
    },
  },
  methods: {
    getAvatarUrl() {
      const LARAVEL_BASE_URL = 'http://localhost:8000'
      const AVATAR_PATH = '/storage/pegawai/default.svg'
      return LARAVEL_BASE_URL + AVATAR_PATH
    },
    handleUserClick(user, timeSlot) {
      alert(
        `Anda mengklik detail pengguna ${user.name} (${user.role}) pada slot ${timeSlot}. Membuka profil...`,
      )
    },
  },
}
</script>

<template>
  <div class="schedule-card-mobile">
    <div class="card-wrapper">
      <div class="card-background"></div>
      <div class="card-content">
        <div class="day-header">
          <span class="day-label">{{ dayLabel }}</span>
        </div>

        <div class="schedule-grid">
          <div v-for="(slot, index) in scheduleData" :key="index" class="time-slot-item">
            <div class="time-range-column">
              <span class="time-range">{{ slot.time }}</span>
            </div>

            <div class="user-list-column">
              <div
                v-for="(user, userIndex) in slot.users"
                :key="userIndex"
                class="user-group clickable"
                @click="handleUserClick(user, slot.time)"
              >
                <div class="user-avatar-container">
                  <img
                    class="user-avatar"
                    :src="getAvatarUrl()"
                    alt="User Avatar"
                    width="34"
                    height="34"
                  />
                </div>
                <div class="user-details">
                  <span class="user-name">{{ user.name }}</span>
                  <span class="user-role" :class="user.role ? user.role.toLowerCase() : ''">{{
                    user.role
                  }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="menu-buttons-placeholder"></div>
      </div>
    </div>
  </div>
</template>


<style scoped>
.time-range-column {
  width: 35%;
  flex-shrink: 0;
  padding-right: 8px;
  box-sizing: border-box;
}

.time-range {
  white-space: nowrap;
  color: #000;
  font-size: 14px;
  font-weight: 400;
  line-height: 18px;
}

.user-list-column {
  flex-grow: 1;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: nowrap;
  /* gap: 8px 10px; */
}

.user-group {
  display: flex;
  align-items: center;
  gap: 5px;
  flex: 1 1 45%;
  min-width: 100px;
  overflow: visible;
  cursor: pointer;
  padding: 5px;
  border-radius: 8px;
  transition: background-color 0.2s;
}

.user-details {
  display: flex;
  flex-direction: column;
  justify-content: center;
  min-width: 50px;
  white-space: normal;
  word-break: break-word;
}

.schedule-card-mobile {
  max-width: 500px;
  margin: 0 1em;
  padding: 10px;
  box-sizing: border-box;
}
.card-wrapper {
  position: relative;
  width: 100%;
  padding-bottom: 20px;
  border-radius: 15px;
  flex-shrink: 0;
  font-family:
    'Poppins',
    -apple-system,
    Roboto,
    Helvetica,
    sans-serif;
  box-sizing: border-box;
  overflow: hidden;
}
.card-background {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: #ebe0ff;
  z-index: 0;
}
.card-content {
  position: relative;
  width: 100%;
  z-index: 1;
  padding: 10px;
}
.day-header {
  display: flex;
  justify-content: center;
  margin-bottom: 10px;
}
.day-label {
  color: #000;
  font-size: 14px;
  font-weight: 800;
  line-height: normal;
  padding: 4px 0;
  text-align: center;
}
.schedule-grid {
  display: flex;
  flex-direction: column;
  padding: 0 5px;
}
.time-slot-item:last-child {
  border-bottom: 1px solid rgba(0, 0, 0, 0.1);
}
.user-name {
  color: #000;
  font-size: 14px;
  font-weight: 400;
  line-height: normal;
  margin-top: 0;
}
.user-role {
  font-size: 7px;
  font-weight: 800;
  line-height: normal;
  text-transform: uppercase;
}
.admin {
  color: #7152ad;
}
.cashier {
  color: #7152ad;
}
.clickable:hover {
  background-color: #e3d5f8;
}
.user-avatar-container {
  width: 34px;
  height: 34px;
  flex-shrink: 0;
  border-radius: 50%;
  overflow: hidden;
}
.user-avatar {
  display: block;
  width: 100%;
  height: 100%;
  border: 1px solid #7152ad20;
  object-fit: cover;
}
.menu-buttons-placeholder {
  position: absolute;
  top: 20px;
  right: 10px;
  width: 90px;
  height: 120px;
  opacity: 0.1;
  border-radius: 15px;
  background-color: #ebe0ff;
  z-index: 0;
  pointer-events: none;
}

@media (min-width: 767px) {
  .schedule-card-mobile {
    margin: 0;
    padding: 10px;
    width: 45%;
  }
}
</style>
