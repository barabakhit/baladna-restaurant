// ===== التسجيل =====
let nameInput = document.getElementById("name");
let phoneInput = document.getElementById("phone");
let passwordInput = document.getElementById("password");
let registerBtn = document.getElementById("registerBtn");
let welcome = document.getElementById("welcome");

let customer = null;

registerBtn.addEventListener("click", function () {
    let name = nameInput.value;
    let phone = phoneInput.value;
    let password = passwordInput.value;

    if (name === "" || phone === "" || password === "") {
        welcome.textContent = "عبي كل الحقول أول";
    } else if (phone.length < 10) {
        welcome.textContent = "رقم التلفون لازم يكون 10 أرقام";
    } else if (password.length < 6) {
        welcome.textContent = "كلمة السر لازم تكون 6 أحرف أو أكثر";
    } else {
        customer = {
            name: name,
            phone: phone,
            password: password
        };
        welcome.textContent = "أهلاً " + customer.name + "، تم تسجيلك بنجاح";
    }
});

// ===== المنيو: مصفوفة وحلقة =====
let menu = ["برغر", "بيتزا", "شاورما", "سلطة"];
let prices = [25, 40, 20, 15];
let menuList = document.getElementById("menuList");

for (let i = 0; i < menu.length; i++) {
    let item = document.createElement("li");
    item.textContent = menu[i] + " - " + prices[i] + " شيكل";
    menuList.appendChild(item);
}

// ===== الدالة: السعر مع الضريبة =====
function finalPrice(price) {
    let total = price + price * 0.16;
    return total;
}

// ===== الطلب =====
let qty = document.getElementById("qty");
let calcBtn = document.getElementById("calcBtn");
let result = document.getElementById("result");

calcBtn.addEventListener("click", function () {
    if (customer === null) {
        result.textContent = "سجلي أول قبل ما تطلبي";
    } else if (qty.value === "") {
        result.textContent = "اكتبي عدد الوجبات أول";
    } else {
        let quantity = Number(qty.value);
        let total = quantity * 25;

        if (total >= 100) {
            total = total - total * 0.20;
        } else if (total >= 50) {
            total = total - total * 0.10;
        }

        let withTax = finalPrice(total);

        let delivery;
        if (total >= 50) {
            delivery = "التوصيل مجاني";
        } else {
            delivery = "التوصيل 10 شيكل";
        }

        result.textContent = customer.name + "، المجموع مع الضريبة " + withTax + " شيكل، " + delivery;
    }
});