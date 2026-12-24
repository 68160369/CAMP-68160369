
<h1>Workshop #HTML - FORM</h1>

<style>
   label {
    display: inline-block;
    width: 120px;
    vertical-align: middle;
}

.gender-option,
.music-option,
.consent-option {
    width: auto;
    white-space: nowrap;
}

table {
    border-spacing: 0 3px;
}

textarea {
    width: 135px;
    height: 60px;
    vertical-align: middle;
}
</style>
    <form>
        <table>
            <tr>
                <td>
                    <label for="username">ชื่อ</label>
                    <input type="text" id="username" name="username">
                </td>
            </tr>

            <tr>
                <td>
                    <label for="surname">สกุล</label>
                    <input type="text" id="surname" name="surname">
                </td>
            </tr>

            <tr>
                <td>
                    <label for="birthday">วัน/เดือน/ปีเกิด</label>
                    <input type="date" id="birthday" name="birthday">
                </td>
            </tr>

            <tr>
                <td>
                    <label for="age">อายุ</label>
                    <input type="number" id="age" name="age">
                </td>
            </tr>

            <tr>
                <td>
                    <label>เพศ</label>
                    <input type="radio" id="male" name="gender" value="male">
                    <label class="gender-option" for="male">ชาย</label>

                    <input type="radio" id="female" name="gender" value="female">
                    <label class="gender-option" for="female">หญิง</label>
                </td>
            </tr>

            <tr>
                <td>
                    <label for="picture">รูป</label>
                    <input type="file" id="picture" name="picture">
                </td>
            </tr>

            <tr>
                <td>
                    <label for="address">ที่อยู่</label>
                    <textarea id="address" name="address"></textarea>
                </td>
            </tr>

            <tr>
                <td>
                    <label for="Colors">สีที่ชอบ</label>
                    <select id="Colors" name="Colors">
                        <option value="red">แดง</option>
                        <option value="green">เขียว</option>
                        <option value="blue">น้ำเงิน</option>
                        <option value="yellow">เหลือง</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td>
                    <label>แนวเพลงที่ชอบ</label>
                    <input type="checkbox" id="เพื่อชีวิต" name="music_genre" value="เพื่อชีวิต">
                    <label class="music-option" for="เพื่อชีวิต">เพื่อชีวิต</label>
                    <input type="checkbox" id="ลูกทุ่ง" name="music_genre" value="ลูกทุ่ง">
                    <label class="music-option" for="ลูกทุ่ง">ลูกทุ่ง</label>
                    <input type="checkbox" id="อื่นๆ" name="music_genre" value="อื่นๆ">
                    <label class="music-option" for="อื่นๆ">อื่นๆ</label>
                </td>
            </tr>

            <tr>
                <td>
                    <input type="checkbox" id="consent" name="consent" value="yes">
                    <label class="consent-option" for="consent">
                        ยินยอมให้เก็บข้อมูล
                    </label>
                </td>
            </tr>

            <tr>
                <td class="buttons">
                    <input type="reset" value="Reset">
                    <input type="submit" value="Submit">
                </td>
            </tr>
        </table>
    </form>
