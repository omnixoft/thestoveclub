/* Multi-page template: each screen is its own .html file */
var PAGE_FILES = {dashboard:"dashboard.html",orders:"orders.html",pos:"pos.html",categories:"categories.html",subcategories:"sub-categories.html",products:"products.html","product-form":"product-form.html",today:"today-report.html",revenue:"revenue.html",executive:"executive-report.html",topselling:"top-selling-products.html",areasales:"area-wise-sales.html",branches:"branches.html",branchdetail:"branch-detail.html",cities:"cities.html",areas:"areas.html",fees:"delivery-fees.html",integrations:"integrations.html",reviews:"reviews.html",carts:"abandoned-carts.html",profile:"profile.html",login:"login.html",signedout:"signed-out.html"};

/* ==================== DATA (sample) ==================== */

/* Bind only when the element exists on this page */
function on(id, ev, fn){ var el=document.getElementById(id); if(el) el.addEventListener(ev, fn); }
function setHTML(id, html){ var el=document.getElementById(id); if(el) el.innerHTML=html; }
var CATS = ["Appetizer","Stove Speciality","Mandi","Mutton's Heaven","Continental & Chinese","Mutton Karahi","Chicken Karahi","Beef BBQ","Chicken BBQ","Beef Roll","Chicken Roll","Dessert","Tandoor","Beverages","Extra","Deals"];
var DISHES = [
 {n:"Dynamite Chicken",c:"Appetizer",p:800,veg:0},{n:"Dynamite Fries",c:"Appetizer",p:450,veg:1},
 {n:"Plain Fries",c:"Appetizer",p:350,veg:1},{n:"Balochi Boti",c:"Stove Speciality",p:800,veg:0},
 {n:"Brain Masala",c:"Stove Speciality",p:1300,veg:0},{n:"Classic Platter",c:"Stove Speciality",p:2150,veg:0},
 {n:"Pathaka Platter",c:"Stove Speciality",p:2200,veg:0},{n:"Paneer Reshmi Handi",c:"Stove Speciality",p:1900,veg:1},
 {n:"Shahi Handi",c:"Stove Speciality",p:1900,veg:0},{n:"Chicken Mandi",c:"Mandi",p:1700,veg:0},
 {n:"Mutton Mandi",c:"Mandi",p:3000,veg:0},{n:"Mutton Haneeth",c:"Mandi",p:5700,veg:0},
 {n:"Mutton Ribs",c:"Mutton's Heaven",p:5900,veg:0},{n:"Alfredo Pasta",c:"Continental & Chinese",p:1300,veg:0},
 {n:"Chicken Manchurian",c:"Continental & Chinese",p:1000,veg:0},{n:"Mutton White Karahi",c:"Mutton Karahi",p:2300,veg:0},
 {n:"Chicken White Karahi",c:"Chicken Karahi",p:1900,veg:0},{n:"Beef Seekh Kabab",c:"Beef BBQ",p:800,veg:0},
 {n:"Malai Boti",c:"Chicken BBQ",p:900,veg:0},{n:"Chicken Mayo Roll",c:"Chicken Roll",p:330,veg:0},
 {n:"Knafeh",c:"Dessert",p:1000,veg:1},{n:"Garlic Naan",c:"Tandoor",p:80,veg:1},
 {n:"Chapati",c:"Tandoor",p:25,veg:1},{n:"Soft Drink 1.5L",c:"Beverages",p:250,veg:1}
];
var AREAS = ["Gulshan-e-Iqbal","North Nazimabad","PECHS","Clifton","DHA","Bahadurabad","Federal B Area","Nazimabad","Gulistan-e-Johar","Malir","Korangi","Landhi","Saddar","Liaquatabad","Orangi Town","Gulshan-e-Maymar","Scheme 33","Surjani Town","Shah Faisal Colony","Buffer Zone"];
var CUSTOMERS = [["Ahmed Raza","0301 2345678"],["Fatima Khan","0321 9876543"],["Bilal Hussain","0333 4567890"],["Ayesha Siddiqui","0300 1122334"],["Usman Tariq","0345 6677889"],["Hira Shahid","0312 3456789"],["Ali Nawaz","0308 9988776"],["Mahnoor Asif","0332 2233445"],["Hamza Iqbal","0301 5566778"],["Zainab Fatima","0322 3344556"]];
var STATUSES = ["Pending","Accepted","Preparing","Delivered","Completed","Cancelled"];
var PAYMENTS = ["Cash","COD","Online"];
var SOURCES = ["Website","Offline","POS","WhatsApp"];
function rs(n){return "Rs. "+n.toLocaleString("en-US")}
function initials(n){return n.split(" ").map(function(w){return w[0]}).join("").slice(0,2).toUpperCase()}
var PALETTE = ["rgb(30,70,52)","rgb(187,150,31)","rgb(140,74,47)","rgb(46,94,140)","rgb(107,78,158)","rgb(31,122,109)","rgb(160,61,99)","rgb(84,104,46)"];
function tileColor(s){var h=0;for(var i=0;i<s.length;i++)h=(h*31+s.charCodeAt(i))%997;return PALETTE[h%PALETTE.length]}
function esc(s){return String(s).replace(/&/g,"&amp;").replace(/</g,"&lt;")}

var ORDERS = [];
(function(){
  var times=["7:24 PM","7:41 PM","8:05 PM","8:18 PM","8:37 PM","9:02 PM","9:15 PM","9:33 PM","9:48 PM","10:06 PM","10:21 PM","10:44 PM"];
  for(var i=0;i<12;i++){
    var cu=CUSTOMERS[i%CUSTOMERS.length];
    var d1=DISHES[(i*3)%DISHES.length], d2=DISHES[(i*5+2)%DISHES.length];
    var items=[{n:d1.n,q:1+(i%2),p:d1.p},{n:d2.n,q:1,p:d2.p},{n:"Garlic Naan",q:2,p:80}];
    var total=items.reduce(function(s,x){return s+x.q*x.p},0)+150;
    ORDERS.push({id:2041-i, time:times[times.length-1-i], cust:cu[0], phone:cu[1], items:items, total:total,
      pay:PAYMENTS[i%3], status:STATUSES[i%6], src:SOURCES[i%4], type:["Delivery","Delivery","Pickup","Dine-in"][i%4],
      addr: AREAS[i%AREAS.length]+", Karachi"});
  }
})();

/* ==================== ICONS ==================== */
function ic(p){return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">'+p+'</svg>'}
var I = {
 dash: ic('<rect x="3" y="3" width="7.5" height="7.5" rx="1.5"/><rect x="13.5" y="3" width="7.5" height="7.5" rx="1.5"/><rect x="3" y="13.5" width="7.5" height="7.5" rx="1.5"/><rect x="13.5" y="13.5" width="7.5" height="7.5" rx="1.5"/>'),
 orders: ic('<path d="M6 3h12l1 18H5L6 3Z"/><path d="M9 8h6M9.5 12.5h5"/>'),
 pos: ic('<rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8M12 17v4M7.5 9h4M7.5 12.5h6"/>'),
 cat: ic('<path d="M4 5h16M4 12h16M4 19h10"/>'),
 sub: ic('<path d="M5 5h14M8 12h11M11 19h8"/>'),
 prod: ic('<path d="M4 8.5 12 4l8 4.5v7L12 20l-8-4.5v-7Z"/><path d="M4 8.5 12 13l8-4.5M12 13v7"/>'),
 chart: ic('<path d="M4 20V10M10 20V4M16 20v-8M21 20H3"/>'),
 money: ic('<circle cx="12" cy="12" r="8.5"/><path d="M12 7v10M15 9.2c-.6-1-1.7-1.4-3-1.4-1.7 0-3 .9-3 2.2 0 3 6 1.6 6 4.2 0 1.3-1.3 2.2-3 2.2-1.4 0-2.6-.6-3.2-1.6"/>'),
 exec: ic('<path d="M4 19a9 9 0 1 1 3 6.7"/><path d="M12 8v4l3 2"/>'),
 trophy: ic('<path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M8 5H4.5a3.5 3.5 0 0 0 3.6 4.5M16 5h3.5a3.5 3.5 0 0 1-3.6 4.5M12 13v3M8 20h8M10 16h4l.6 4H9.4L10 16Z"/>'),
 pin: ic('<path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11Z"/><circle cx="12" cy="10" r="2.6"/>'),
 branch: ic('<path d="M4 21V9l8-5 8 5v12"/><path d="M9.5 21v-6h5v6M2.5 21h19"/>'),
 city: ic('<path d="M4 21V6a1 1 0 0 1 1-1h8a1 1 0 0 1 1 1v15M14 10h5a1 1 0 0 1 1 1v10M3 21h18M7.5 9h3M7.5 13h3M7.5 17h3"/>'),
 fee: ic('<path d="M5 8h14l-1.5 11h-11L5 8Z"/><path d="M8.5 8a3.5 3.5 0 0 1 7 0M9 13.5h6"/>'),
 star: ic('<path d="m12 3.5 2.6 5.3 5.9.9-4.3 4.1 1 5.8-5.2-2.7-5.2 2.7 1-5.8L3.5 9.7l5.9-.9L12 3.5Z"/>'),
 cart: ic('<circle cx="9" cy="20" r="1.6"/><circle cx="17.5" cy="20" r="1.6"/><path d="M3 3h2.5l2.3 12h10.4l2-8H6"/>'),
 plug: ic('<path d="M9 3v6M15 3v6M6 9h12v3a6 6 0 0 1-12 0V9ZM12 18v3"/>'),
 print: ic('<path d="M6 9V3h12v6M6 18H4V9h16v9h-2M6 14h12v7H6z"/>'),
 plus: ic('<path d="M12 5v14M5 12h14"/>'),
 edit: ic('<path d="M4 20h4L19.5 8.5a2.1 2.1 0 0 0-3-3L5 17v3Z"/><path d="m13.5 6.5 3 3"/>'),
 trash: ic('<path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/>'),
 eye: ic('<path d="M2.5 12S6 5 12 5s9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z"/><circle cx="12" cy="12" r="3"/>'),
 check: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="m4.5 12.5 5 5 10-11"/></svg>',
 wa: ic('<path d="M12 3.5a8.5 8.5 0 0 0-7.3 12.8L3.5 20.5l4.3-1.1A8.5 8.5 0 1 0 12 3.5Z"/><path d="M9 9.2c.5 2.3 3.4 5.2 5.8 5.8l1.4-1.4 2.3 1.1c-.3 1.5-1.3 2.2-2.7 1.9C10.6 15.7 7.3 12.4 6.6 8.2 6.3 6.8 7 5.8 8.5 5.5L9.6 7.8 9 9.2Z"/>'),
 download: ic('<path d="M12 4v11M7 11l5 5 5-5M4.5 20h15"/>')
};

/* ==================== NAV ==================== */
var NAV = [
 {t:"Dashboard", id:"dashboard", icon:"dash"},
 {g:"Orders"},
 {t:"Orders", id:"orders", icon:"orders", cnt:"12"},
 {t:"Counter (POS)", id:"pos", icon:"pos"},
 {g:"Menu"},
 {t:"Categories", id:"categories", icon:"cat"},
 {t:"Sub Categories", id:"subcategories", icon:"sub"},
 {t:"Products", id:"products", icon:"prod"},
 {g:"Reporting"},
 {t:"Today Report", id:"today", icon:"chart"},
 {t:"Revenue", id:"revenue", icon:"money"},
 {t:"Executive Report", id:"executive", icon:"exec"},
 {t:"Top Selling Products", id:"topselling", icon:"trophy"},
 {t:"Area Wise Sales", id:"areasales", icon:"pin"},
 {g:"Operations"},
 {t:"Branches", id:"branches", icon:"branch"},
 {t:"Cities", id:"cities", icon:"city"},
 {t:"Areas", id:"areas", icon:"pin"},
 {t:"Delivery Fees", id:"fees", icon:"fee"},
 {g:"Engagement"},
 {t:"Reviews", id:"reviews", icon:"star"},
 {t:"Abandoned Carts", id:"carts", icon:"cart"},
 {g:"Settings"},
 {t:"Integrations", id:"integrations", icon:"plug"},
 {t:"Printer Settings", id:"printer", icon:"print", modal:"printerModal"}
];
var TITLES = {dashboard:["Dashboard","The Stove Club · Karachi"], orders:["Orders","Manage delivery, dine-in & pickup orders"], pos:["Counter (POS)",""], categories:["Categories","16 menu categories"], subcategories:["Sub Categories","Group dishes inside a category"], products:["Products","90 dishes on the menu"], "product-form":["Product","Add or edit a dish"], today:["Today Report","Tonight's service so far"], revenue:["Revenue","Sales performance by branch & date"], executive:["Executive Report","The full picture in one view"], topselling:["Top Selling Products","Best performers on the menu"], areasales:["Area Wise Sales","Where orders come from"], branches:["Branches","1 active branch"], branchdetail:["Branch — Karachi","Branch performance & details"], cities:["Cities","Delivery cities"], areas:["Areas","169 delivery areas"], fees:["Delivery Fees","Fee per area"], integrations:["Integrations","Pixels, analytics & payments"], reviews:["Reviews","Customer feedback"], carts:["Abandoned Carts","Recover lost checkouts"], printer:["Printer Settings","Receipt & kitchen printers"], profile:["My Profile","Account settings"], signedout:["Signed Out",""]};

/* ==================== SHARED BUILDERS ==================== */
function head(title, sub, actions){
  return '<div class="page-head"><div><h2>'+title+'</h2><p>'+sub+'</p></div><div class="sp">'+(actions||"")+'</div></div>';
}
function statCard(icon, cls, label, val, trend){
  return '<div class="card stat"><div class="ic '+cls+'">'+icon+'</div><label>'+label+'</label><div class="val">'+val+'</div><div class="trend">'+trend+'</div></div>';
}
function tblTools(searchPh, extra){
  return '<div class="tbl-tools"><div class="searchbox"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg><input type="search" placeholder="'+searchPh+'" oninput="toastlessFilter(this)"></div>'+(extra||"")+'<div class="entries">Show <select><option>10</option><option>25</option><option>50</option></select> entries</div></div>';
}
function pager(showing, total){
  return '<div class="pager"><span>Showing '+showing+' of '+total+' entries</span><div class="pages"><button>Prev</button><button class="cur">1</button><button>2</button><button>3</button><button>Next</button></div></div>';
}
function statusBadge(s){ return '<span class="badge b-'+s.toLowerCase()+'">'+s+'</span>' }
function payBadge(p){ return '<span class="badge '+(p==="Online"?"b-paid":p==="COD"?"b-cod":"b-plain")+'" style="'+(p==="Cash"?"background:var(--cream2);color:var(--ink2)":"")+'">'+p+'</span>' }
function rowActions(editFn){
  return '<div class="row-actions"><button class="icon-btn" title="Edit" onclick="'+editFn+'">'+I.edit+'</button><button class="icon-btn danger" title="Delete" onclick="askDelete()">'+I.trash+'</button></div>';
}
function toastlessFilter(inp){
  var q = inp.value.toLowerCase();
  var wrap = inp.closest(".card"); if(!wrap) return;
  wrap.querySelectorAll("tbody tr").forEach(function(tr){ tr.style.display = tr.textContent.toLowerCase().indexOf(q)>-1 ? "" : "none"; });
}
function lineChart(w,h,pts,max,color,fill){
  var stepX = w/(pts.length-1);
  var path = pts.map(function(v,i){ return (i===0?"M":"L")+(i*stepX).toFixed(1)+","+(h-(v/max)*(h-14)-4).toFixed(1) }).join(" ");
  var area = path+" L"+w+","+h+" L0,"+h+" Z";
  var dots = pts.map(function(v,i){ return '<circle cx="'+(i*stepX).toFixed(1)+'" cy="'+(h-(v/max)*(h-14)-4).toFixed(1)+'" r="3.5" fill="#fff" stroke="'+color+'" stroke-width="2.2"/>' }).join("");
  return '<svg viewBox="0 0 '+w+' '+h+'" style="width:100%;height:auto;display:block" preserveAspectRatio="none"><path d="'+area+'" fill="'+fill+'"/><path d="'+path+'" fill="none" stroke="'+color+'" stroke-width="2.6" stroke-linecap="round"/>'+dots+'</svg>';
}


/* ==================== PAGES ==================== */
var PAGES = {};

/* ---------- DASHBOARD ---------- */
PAGES.dashboard = function(){
  var revPts=[18200,22400,19800,26100,31500,28900,34200];
  var days=["Thu","Fri","Sat","Sun","Mon","Tue","Wed"];
  var recent = ORDERS.slice(0,6).map(function(o){
    return '<tr><td><b>#'+o.id+'</b></td><td>'+o.cust+'<div class="muted">'+o.phone+'</div></td><td><b>'+rs(o.total)+'</b></td><td>'+statusBadge(o.status)+'</td><td>Today, '+o.time+'</td><td><button class="btn btn-line btn-sm" onclick="openOrder('+o.id+')">Details</button></td></tr>';
  }).join("");
  var areaRank = AREAS.slice(0,5).map(function(a,i){
    var amt=[68400,52150,44900,38750,31200][i];
    return '<div class="rank-row"><span class="rank-no">'+(i+1)+'</span><div class="grow"><b>'+a+'</b><div class="bar"><i style="width:'+(100-i*16)+'%"></i></div></div><span class="amt">'+rs(amt)+'</span></div>';
  }).join("");
  var catList = CATS.slice(0,6).map(function(c,i){
    return '<div class="rank-row"><span class="thumb" style="background:'+tileColor(c)+';width:38px;height:38px;font-size:15px">'+esc(initials(c))+'</span><div class="grow"><b>'+esc(c)+'</b><div class="muted">'+(4+(i*3)%11)+' products</div></div><span class="badge b-active">Available</span></div>';
  }).join("");
  return head("The Stove Club","Performance overview across 1 branch · Wednesday, 16 December 2026 <span class='sample-note'>(sample figures)</span>",
    '<button class="btn btn-line" onclick="openModal(\'storeModal\')">'+I.eye+' Manage Status</button><button class="btn btn-gold" onclick="go(\'orders\')">View Orders</button>')
  + '<div class="grid g-stats" style="margin-bottom:18px">'
  + statCard(I.money,"","Total Revenue","Rs. 1,84,250",'<span class="up">▲ 12.4%</span> vs last week')
  + statCard(I.chart,"grn","Avg. Order Value","Rs. 1,940",'<span class="up">▲ 3.1%</span> vs last week')
  + statCard(I.prod,"blu","Products","90",'<span>Across 16 categories</span>')
  + statCard(I.branch,"","Branches","1",'<span>Karachi · Active</span>')
  + statCard(I.orders,"red","Cancelled Loss","Rs. 9,640",'<span class="dn">149 orders</span> all time')
  + '</div>'
  + '<div class="grid g-dash" style="margin-bottom:18px"><div class="card"><div style="display:flex;flex-wrap:wrap;gap:10px;align-items:center"><div style="flex:1"><h3>Revenue Analysis</h3><p class="sub" style="margin:0">Daily revenue · Last 7 Days</p></div><div class="chart-legend"><span><i style="background:var(--gold)"></i>Revenue</span></div><select class="inp" style="width:auto;min-height:40px"><option>Last 7 Days</option><option>Last 30 Days</option><option>This Month</option></select></div>'
  + '<div style="margin-top:16px">'+lineChart(640,190,revPts,36000,"#BB961F","rgba(187,150,31,.13)")+'</div>'
  + '<div style="display:flex;justify-content:space-between;color:var(--ink3);font-size:12px;margin-top:6px">'+days.map(function(d){return "<span>"+d+"</span>"}).join("")+'</div></div>'
  + '<div class="card"><h3>Order Channels</h3><p class="sub">Where tonight&rsquo;s orders come from</p>'
  + '<div style="margin-bottom:16px"><div style="display:flex;justify-content:space-between"><b>Delivery</b><b>82%</b></div><div class="bar"><i class="grn" style="width:82%"></i></div><div class="muted" style="margin-top:4px">1,881 completed delivery orders all time</div></div>'
  + '<div><div style="display:flex;justify-content:space-between"><b>Takeaway</b><b>18%</b></div><div class="bar"><i style="width:18%"></i></div><div class="muted" style="margin-top:4px">Counter orders rung up on the POS terminal (sample)</div></div>'
  + '<hr style="border:0;border-top:1px solid var(--line2);margin:18px 0"><h3 style="font-size:17px">Active Branches</h3>'
  + '<div class="rank-row"><span class="thumb" style="background:var(--green)">K</span><div class="grow"><b>Karachi</b><div class="muted">Gulshan-e-Iqbal · 7 PM – 2 AM</div></div><span class="badge b-active">Active</span></div>'
  + '</div></div>'
  + '<div class="card" style="margin-bottom:18px"><div style="display:flex;align-items:center;gap:10px"><div style="flex:1"><h3>Recent Orders</h3><p class="sub" style="margin:0">Latest orders across all channels</p></div><button class="btn btn-line btn-sm" onclick="go(\'orders\')">View All</button></div>'
  + '<div class="tbl-wrap" style="margin-top:14px"><table><thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th><th></th></tr></thead><tbody>'+recent+'</tbody></table></div></div>'
  + '<div class="grid g-3">'
  + '<div class="card"><h3>Branch Wise Sales</h3><p class="sub">Sample · this month</p><div class="rank-row"><span class="rank-no">1</span><div class="grow"><b>Karachi</b><div class="bar"><i class="grn" style="width:100%"></i></div></div><span class="amt">Rs. 5,42,800</span></div><div class="muted" style="margin-top:10px">Only branch — 100% of sales</div></div>'
  + '<div class="card"><h3>Area Wise Sales</h3><p class="sub">Top delivery areas · sample</p>'+areaRank+'</div>'
  + '<div class="card"><div style="display:flex;align-items:center"><div style="flex:1"><h3>Menu Categories</h3><p class="sub" style="margin:0">16 categories</p></div><button class="btn btn-line btn-sm" onclick="go(\'categories\')">Manage Menu</button></div><div style="margin-top:8px">'+catList+'</div></div>'
  + '</div>'
  + '<p class="foot-note">The Stove Club Admin · Redesign preview with sample data</p>';
};

/* ---------- ORDERS ---------- */
var orderTab = "all";
PAGES.orders = function(){
  var tabs = [["all","All Orders","2,030"],["delivery","Delivery","1,742"],["dinein","Dine-in","96"],["pickup","Pickup","43"],["completed","Completed","1,881"],["cancelled","Cancelled","149"]];
  var tabHtml = tabs.map(function(t){ return '<button class="tab'+(orderTab===t[0]?" active":"")+'" onclick="setOrderTab(\''+t[0]+'\')">'+t[1]+' <span class="n">'+t[2]+'</span></button>' }).join("");
  var list = ORDERS.filter(function(o){
    if(orderTab==="all") return true;
    if(orderTab==="completed") return o.status==="Completed"||o.status==="Delivered";
    if(orderTab==="cancelled") return o.status==="Cancelled";
    return o.type.toLowerCase().replace("-","")===orderTab;
  });
  if(!list.length) list = ORDERS.slice(0,4);
  var rows = list.map(function(o){
    var itemTxt = o.items.map(function(x){return x.q+" × "+x.n}).join(", ");
    return '<tr><td><input type="checkbox" style="width:17px;height:17px;accent-color:var(--gold)"></td><td><b>#'+o.id+'</b></td><td>16 Dec 2026<div class="muted">'+o.time+'</div></td>'
    + '<td><b>'+o.cust+'</b><div class="muted">'+o.phone+'</div></td><td style="max-width:230px">'+esc(itemTxt)+'</td><td>'+o.src+'</td><td><b>'+rs(o.total)+'</b></td><td>'+payBadge(o.pay)+'</td><td>'+statusBadge(o.status)+'</td>'
    + '<td><button class="btn btn-gold btn-sm" onclick="openOrder('+o.id+')">Details</button></td></tr>';
  }).join("");
  return head("Orders","2,030 orders all time · 12 in tonight&rsquo;s service <span class='sample-note'>(sample rows)</span>",
    '<button class="btn btn-line" onclick="toast(\'Orders exported as CSV (sample)\')">'+I.download+' Export</button><button class="btn btn-gold" onclick="go(\'pos\')">'+I.plus+' New Order (POS)</button>')
  + '<div class="tabs">'+tabHtml+'</div>'
  + '<div class="card">'+tblTools("Search by order ID, customer or phone…",'<select class="inp" style="width:auto;min-height:42px"><option>All Branches</option><option>Karachi</option></select>')
  + '<div class="tbl-wrap"><table><thead><tr><th></th><th>Order ID</th><th>Date &amp; Time</th><th>Customer</th><th>Items</th><th>Source</th><th>Total</th><th>Payment</th><th>Status</th><th></th></tr></thead><tbody>'+rows+'</tbody></table></div>'
  + pager("1 to "+list.length, "2,030")+'</div>';
};
function setOrderTab(t){ orderTab=t; renderPage(); }

/* ---------- CATEGORIES ---------- */
PAGES.categories = function(){
  var rows = CATS.map(function(c,i){
    return '<tr><td>'+(101+i)+'</td><td>The Stove Club — Karachi</td><td><div class="cell-flex"><span class="thumb" style="background:'+tileColor(c)+'">'+esc(initials(c))+'</span><span class="nm">'+esc(c)+'</span></div></td>'
    + '<td><span class="thumb" style="background:linear-gradient(135deg,'+tileColor(c)+','+tileColor(c+"x")+');width:56px;border-radius:11px"></span></td>'
    + '<td>'+(i+1)+'</td><td><label class="switch"><input type="checkbox" '+(i===14?"":"checked")+' onchange="toast(this.checked?\'Category set to Available\':\'Category set to Unavailable\')"><span class="tr"></span></label> <span class="muted">'+(i===14?"Unavailable":"Available")+'</span></td>'
    + '<td>'+rowActions("editCategory('"+esc(c).replace(/'/g,"\\'")+"')")+'</td></tr>';
  }).join("");
  return head("Categories","16 categories on the live menu",'<button class="btn btn-gold" onclick="openModal(\'catModal\')">'+I.plus+' Create New</button>')
  + '<div class="card">'+tblTools("Search categories…")
  + '<div class="tbl-wrap"><table><thead><tr><th>ID</th><th>Restaurant</th><th>Name</th><th>Image</th><th>Display Order</th><th>Status</th><th>Actions</th></tr></thead><tbody>'+rows+'</tbody></table></div>'
  + pager("1 to 16","16")+'</div>';
};
function editCategory(name){ document.getElementById("catModalTitle").textContent="Edit Category"; document.getElementById("catName").value=name; openModal("catModal"); }

/* ---------- SUB CATEGORIES ---------- */
var SUBCATS = [["Chicken Karahi","Half / Full",1],["Mutton Karahi","Half / Full",2],["Mandi","Single / Family",3],["Beverages","Can / Bottle / 1.5 Litre",4],["Tandoor","Naan & Roti",5]];
PAGES.subcategories = function(){
  var rows = SUBCATS.map(function(s,i){
    return '<tr><td>'+(201+i)+'</td><td>'+esc(s[0])+'</td><td><div class="cell-flex"><span class="thumb" style="background:'+tileColor(s[1])+'">'+esc(initials(s[1]))+'</span><span class="nm">'+esc(s[1])+'</span></div></td><td><span class="thumb" style="background:linear-gradient(135deg,'+tileColor(s[1])+','+tileColor("Karahi")+');width:56px"></span></td><td>'+s[2]+'</td><td>'+rowActions("editSubcat('"+esc(s[1])+"')")+'</td></tr>';
  }).join("");
  return head("Sub Categories","Sizes and groupings inside a category",'<button class="btn btn-gold" onclick="openModal(\'subcatModal\')">'+I.plus+' Create New</button>')
  + '<div class="card">'+tblTools("Search sub categories…")
  + '<div class="tbl-wrap"><table><thead><tr><th>ID</th><th>Parent Category</th><th>Name</th><th>Image</th><th>Order</th><th>Actions</th></tr></thead><tbody>'+rows+'</tbody></table></div>'
  + pager("1 to 5","5")
  + '<div class="empty-state"><div class="big">'+I.sub+'</div><b>That&rsquo;s everything — for now</b><p style="margin:5px 0 0">Sub categories you add appear here. The old admin shipped with an empty list; these sample rows show the intended layout.</p></div>'
  + '</div>';
};
function editSubcat(name){ document.getElementById("subcatModalTitle").textContent="Edit Sub Category"; document.getElementById("subcatName").value=name; openModal("subcatModal"); }

/* ---------- PRODUCTS ---------- */
PAGES.products = function(){
  var rows = DISHES.slice(0,12).map(function(d,i){
    var addons = (i*2)%5;
    return '<tr><td>'+(501+i)+'</td><td><div class="cell-flex"><span class="thumb" style="background:linear-gradient(135deg,'+tileColor(d.n)+','+tileColor(d.c)+')">'+esc(initials(d.n))+'</span><span class="nm">'+esc(d.n)+'</span></div></td>'
    + '<td>The Stove Club</td><td>'+esc(d.c)+'</td><td><span class="badge '+(d.veg?"b-veg":"b-nonveg")+'">'+(d.veg?"Veg":"Non-Veg")+'</span></td>'
    + '<td>'+(addons? addons+" Addons" : '<span class="muted">None</span>')+'</td><td><b>'+rs(d.p)+'</b></td>'
    + '<td><label class="switch"><input type="checkbox" '+(i===9?"":"checked")+' onchange="toast(this.checked?\'Product in stock\':\'Product marked out of stock\')"><span class="tr"></span></label></td>'
    + '<td>'+rowActions("go('product-form')")+'</td></tr>';
  }).join("");
  return head("Products","90 products · showing the first 12 <span class='sample-note'>(sample rows, real dish names &amp; prices)</span>",'<button class="btn btn-gold" onclick="go(\'product-form\')">'+I.plus+' Create Product</button>')
  + '<div class="card">'+tblTools("Search products…",'<select class="inp" style="width:auto;min-height:42px"><option>All Categories</option>'+CATS.map(function(c){return "<option>"+esc(c)+"</option>"}).join("")+'</select>')
  + '<div class="tbl-wrap"><table><thead><tr><th>ID</th><th>Product</th><th>Restaurant</th><th>Category</th><th>Type</th><th>Extras</th><th>Price</th><th>Stock / Status</th><th>Actions</th></tr></thead><tbody>'+rows+'</tbody></table></div>'
  + pager("1 to 12","90")+'</div>';
};

/* ---------- PRODUCT FORM ---------- */
PAGES["product-form"] = function(){
  return head("Edit Product","Paneer Reshmi Handi · Stove Speciality",'<button class="btn btn-line" onclick="go(\'products\')">&larr; Back to Products</button>')
  + '<form class="card" onsubmit="event.preventDefault();toast(\'Product saved\');go(\'products\')">'
  + '<div class="form-2">'
  + '<div class="field"><label>Product Name <span class="req">*</span></label><input class="inp" value="Paneer Reshmi Handi"></div>'
  + '<div class="field"><label>Category <span class="req">*</span></label><select class="inp">'+CATS.map(function(c){return "<option"+(c==="Stove Speciality"?" selected":"")+">"+esc(c)+"</option>"}).join("")+'</select></div>'
  + '<div class="field"><label>Sub Category</label><select class="inp"><option>None</option><option>Half / Full</option><option>Single / Family</option></select></div>'
  + '<div class="field"><label>Type</label><select class="inp"><option>Veg</option><option>Non-Veg</option></select></div>'
  + '<div class="field"><label>Price (Rs.) <span class="req">*</span></label><input class="inp" type="number" value="1900"></div>'
  + '<div class="field"><label>Discount Price (Rs.)</label><input class="inp" type="number" placeholder="Optional"></div>'
  + '<div class="field"><label>Stock / Quantity</label><input class="inp" type="number" value="40"></div>'
  + '<div class="field"><label>Display Order</label><input class="inp" type="number" value="8"></div>'
  + '</div>'
  + '<div class="field"><label>Description</label><textarea class="inp">Cottage cheese folded into a creamy reshmi gravy, finished with fresh cream and green chillies. Serves 2–3.</textarea></div>'
  + '<div class="form-2"><div class="field"><label>Product Image</label><div class="upload" onclick="toast(\'Image picker would open here (sample)\')"><b>Upload image</b>Current: paneer-reshmi-handi.jpg</div></div>'
  + '<div class="field"><label>Availability</label><div style="display:flex;align-items:center;gap:11px;padding-top:8px"><label class="switch green"><input type="checkbox" checked id="pfAvail"><span class="tr"></span></label><span>Available for ordering</span></div></div></div>'
  + '<hr style="border:0;border-top:1px solid var(--line2);margin:8px 0 18px">'
  + '<h3 style="font-size:17px">Addons / Extras</h3><p class="sub">Paid extras the customer can add to this dish.</p><div id="addonList"></div>'
  + '<button type="button" class="btn btn-line btn-sm" onclick="addRepRow(\'addonList\',\'Extra Cheese\',\'150\')">'+I.plus+' Add Extra</button>'
  + '<h3 style="font-size:17px;margin-top:26px">Variants / Options</h3><p class="sub">Sizes or styles with their own price.</p><div id="variantList"></div>'
  + '<button type="button" class="btn btn-line btn-sm" onclick="addRepRow(\'variantList\',\'Full\',\'1900\')">'+I.plus+' Add Variant</button>'
  + '<h3 style="font-size:17px;margin-top:26px">Drink Selection</h3><p class="sub">Drinks offered with this dish.</p><div id="drinkList"></div>'
  + '<button type="button" class="btn btn-line btn-sm" onclick="addDrinkRow()">'+I.plus+' Add Drink</button>'
  + '<div style="display:flex;gap:10px;margin-top:28px;flex-wrap:wrap"><button class="btn btn-gold" type="submit" style="min-height:48px;padding:0 30px">Save / Update Product</button><button class="btn btn-line" type="button" onclick="go(\'products\')">Cancel</button></div>'
  + '</form>';
};
function repRow(name, price){
  return '<div class="addon-row"><input class="inp" value="'+esc(name)+'" placeholder="Name"><input class="inp" type="number" value="'+price+'" placeholder="Price (Rs.)"><button type="button" class="icon-btn danger" title="Remove" onclick="this.parentElement.remove();toast(\'Row removed\')">'+I.trash+'</button></div>';
}
function addRepRow(listId, name, price){ document.getElementById(listId).insertAdjacentHTML("beforeend", repRow(name,price)); }
function addDrinkRow(){
  var opts = ["Soft Drink (Can)","Soft Drink 1.5L","Mineral Water","Fresh Lime","Mint Margarita"].map(function(d){return "<option>"+d+"</option>"}).join("");
  document.getElementById("drinkList").insertAdjacentHTML("beforeend", '<div class="addon-row"><select class="inp">'+opts+'</select><input class="inp" type="number" value="120" placeholder="Price (Rs.)"><button type="button" class="icon-btn danger" title="Remove" onclick="this.parentElement.remove();toast(\'Row removed\')">'+I.trash+'</button></div>');
}


/* ==================== REPORTS ==================== */
function dateFilter(extra){
  return '<div style="display:flex;gap:9px;flex-wrap:wrap;align-items:center"><input class="inp" type="date" value="2026-12-16" style="width:auto"><span style="color:var(--ink3)">to</span><input class="inp" type="date" value="2026-12-16" style="width:auto">'+(extra||"")+'</div>';
}
PAGES.today = function(){
  var rows = ORDERS.map(function(o){
    var items = o.items.reduce(function(s,x){return s+x.q},0);
    return '<tr><td><b>#'+o.id+'</b></td><td><b>'+o.cust+'</b><div class="muted">'+o.phone+'</div></td><td>'+items+' items</td><td><b>'+rs(o.total)+'</b></td><td>'+payBadge(o.pay)+'</td><td>'+statusBadge(o.status)+'</td><td>'+o.time+'</td></tr>';
  }).join("");
  return head("Today Report","Wednesday, 16 December 2026 · Karachi branch <span class='sample-note'>(sample figures)</span>",
    dateFilter('<button class="btn btn-line" onclick="toast(\'Report exported (sample)\')">'+I.download+' Export</button><button class="btn btn-gold" onclick="toast(\'Report slip sent (sample)\')">'+I.print+' Slip</button>'))
  + '<div class="grid g-stats" style="margin-bottom:18px;grid-template-columns:repeat(auto-fit,minmax(180px,1fr))">'
  + statCard(I.orders,"","Orders Today","38",'<span class="up">▲ 8</span> vs yesterday')
  + statCard(I.money,"grn","Revenue Today","Rs. 72,480",'<span class="up">▲ 11.2%</span> vs yesterday')
  + statCard(I.check,"grn","Completed","29",'Delivered &amp; completed')
  + statCard(I.trash,"red","Cancelled","3",'Loss of Rs. 4,120')
  + statCard(I.exec,"blu","In Progress","6",'Pending · Accepted · Preparing')
  + '</div>'
  + '<div class="card"><h3>Tonight&rsquo;s Orders</h3><p class="sub">Every order placed today, newest first</p>'
  + '<div class="tbl-wrap"><table><thead><tr><th>Order ID</th><th>Customer</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th>Time</th></tr></thead><tbody>'+rows+'</tbody></table></div>'
  + pager("1 to 12","38")+'</div>';
};

PAGES.revenue = function(){
  var pts=[41200,38900,44600,52300,48150,55900,61400];
  var days=["10 Dec","11 Dec","12 Dec","13 Dec","14 Dec","15 Dec","16 Dec"];
  var rows = days.map(function(d,i){
    return '<tr><td><b>'+d+' 2026</b></td><td>'+(24+((i*7)%19))+' orders</td><td><b>'+rs(pts[i])+'</b></td><td>'+rs(Math.round(pts[i]/(24+((i*7)%19))))+'</td></tr>';
  }).join("");
  return head("Revenue Report","Karachi branch · last 7 days <span class='sample-note'>(sample figures)</span>",
    '<select class="inp" style="width:auto"><option>Karachi (All Branches)</option><option>Karachi</option></select>'+dateFilter('<button class="btn btn-gold" onclick="toast(\'Revenue report refreshed\')">Apply</button>'))
  + '<div class="grid g-stats" style="margin-bottom:18px;grid-template-columns:repeat(auto-fit,minmax(190px,1fr))">'
  + statCard(I.money,"","Total Revenue","Rs. 3,42,450",'<span class="up">▲ 9.6%</span> vs previous 7 days')
  + statCard(I.orders,"grn","Total Orders","238",'Across all channels')
  + statCard(I.chart,"blu","Avg. Order Value","Rs. 1,439",'<span class="up">▲ 2.4%</span>')
  + statCard(I.trash,"red","Cancelled Loss","Rs. 18,290",'41 cancelled orders')
  + '</div>'
  + '<div class="grid g-dash"><div class="card"><h3>Revenue Trend</h3><p class="sub">Daily revenue · last 7 days</p>'+lineChart(640,200,pts,65000,"rgb(187,150,31)","rgba(187,150,31,.13)")
  + '<div style="display:flex;justify-content:space-between;color:var(--ink3);font-size:12px;margin-top:6px">'+days.map(function(d){return "<span>"+d+"</span>"}).join("")+'</div></div>'
  + '<div class="card"><h3>Daily Breakdown</h3><p class="sub">Date · Orders · Revenue</p><div class="tbl-wrap"><table style="min-width:0"><thead><tr><th>Date</th><th>Orders</th><th>Revenue</th><th>Avg.</th></tr></thead><tbody>'+rows+'</tbody></table></div></div></div>';
};

PAGES.executive = function(){
  var donutSegs=[[1881,"rgb(30,92,70)"],[96,"rgb(187,150,31)"],[54,"rgb(46,94,140)"],[149,"rgb(179,64,46)"]];
  var total=2180, acc="", circ=2*Math.PI*52;
  var donut = donutSegs.map(function(s){
    var frac=s[0]/total, seg='<circle cx="70" cy="70" r="52" fill="none" stroke="'+s[1]+'" stroke-width="17" stroke-dasharray="'+(frac*circ).toFixed(1)+' '+circ.toFixed(1)+'" stroke-dashoffset="'+(-(acc/total)*circ).toFixed(1)+'" transform="rotate(-90 70 70)"/>';
    acc+=s[0]; return seg;
  }).join("");
  function barRow(label, pct, amt, cls){
    return '<div style="margin-bottom:14px"><div style="display:flex;justify-content:space-between"><b>'+label+'</b><span><b>'+amt+'</b> <span class="muted">'+pct+'%</span></span></div><div class="bar"><i class="'+(cls||"")+'" style="width:'+pct+'%"></i></div></div>';
  }
  var topAreas = AREAS.slice(0,4).map(function(a,i){ return '<div class="rank-row"><span class="rank-no">'+(i+1)+'</span><div class="grow"><b>'+a+'</b></div><span class="amt">'+rs([68400,52150,44900,38750][i])+'</span></div>' }).join("");
  var topProds = [["Paneer Reshmi Handi",212],["Chicken White Karahi",186],["Mutton Mandi",154],["Dynamite Chicken",141]].map(function(p,i){ return '<div class="rank-row"><span class="rank-no">'+(i+1)+'</span><div class="grow"><b>'+p[0]+'</b><div class="muted">'+p[1]+' sold</div></div><span class="amt">'+rs(p[1]*[1900,1900,3000,800][i])+'</span></div>' }).join("");
  var trend=[18200,22400,19800,26100,31500,28900,34200];
  return head("Executive Report","Wednesday, 16 December 2026 <span class='sample-note'>(sample figures)</span>", dateFilter('<button class="btn btn-gold" onclick="toast(\'Executive report updated\')">Apply</button>'))
  + '<div class="grid g-stats" style="margin-bottom:18px;grid-template-columns:repeat(auto-fit,minmax(190px,1fr))">'
  + statCard(I.money,"","Total Revenue","Rs. 5,42,800",'This month · <span class="up">▲ 14%</span>')
  + statCard(I.orders,"grn","Total Orders","2,180",'All time on this branch')
  + statCard(I.chart,"blu","Avg. Order Value","Rs. 1,612",'<span class="up">▲ 4.2%</span>')
  + statCard(I.star,"","Avg. Rating","4.8 / 5",'From 312 reviews')
  + '</div>'
  + '<div class="grid g-3" style="margin-bottom:18px">'
  + '<div class="card"><h3>Order Status Breakdown</h3><p class="sub">All time · 2,180 orders</p><div style="display:flex;gap:18px;align-items:center;flex-wrap:wrap"><svg viewBox="0 0 140 140" style="width:132px;height:132px;flex:none">'+donut+'<text x="70" y="66" text-anchor="middle" font-family="Playfair Display" font-size="19" font-weight="700" fill="rgb(34,30,22)">2,180</text><text x="70" y="84" text-anchor="middle" font-size="10.5" fill="rgb(138,129,113)">orders</text></svg>'
  + '<div style="flex:1;min-width:130px"><div class="rep-row" style="padding:6px 0"><span style="flex:1">Completed</span><b>1,881</b></div><div class="rep-row" style="padding:6px 0"><span style="flex:1">Delivered</span><b>96</b></div><div class="rep-row" style="padding:6px 0"><span style="flex:1">In Progress</span><b>54</b></div><div class="rep-row" style="padding:6px 0"><span style="flex:1">Cancelled</span><b>149</b></div></div></div></div>'
  + '<div class="card"><h3>Payment Methods</h3><p class="sub">Share of revenue</p>'+barRow("Cash on Delivery",46,"Rs. 2,49,688","")+barRow("Cash (Counter)",31,"Rs. 1,68,268","grn")+barRow("Online",23,"Rs. 1,24,844","")+'</div>'
  + '<div class="card"><h3>Sales Channels</h3><p class="sub">Where orders start</p>'+barRow("Website",58,"1,264 orders","grn")+barRow("WhatsApp",22,"480 orders","")+barRow("POS / Counter",13,"283 orders","")+barRow("Offline / Phone",7,"153 orders","")+'</div>'
  + '</div>'
  + '<div class="grid g-dash"><div class="card"><h3>Sales Trend</h3><p class="sub">Last 7 days</p>'+lineChart(640,180,trend,36000,"rgb(30,92,70)","rgba(30,92,70,.12)")+'</div>'
  + '<div><div class="card" style="margin-bottom:18px"><h3 style="font-size:17px">Top Areas</h3>'+topAreas+'</div><div class="card"><h3 style="font-size:17px">Top Products</h3>'+topProds+'</div></div></div>';
};

PAGES.topselling = function(){
  var top = [["Paneer Reshmi Handi","Stove Speciality",212,1900],["Chicken White Karahi","Chicken Karahi",186,1900],["Mutton Mandi","Mandi",154,3000],["Dynamite Chicken","Appetizer",141,800],["Mutton White Karahi","Mutton Karahi",128,2300],["Classic Platter","Stove Speciality",117,2150],["Chicken Mandi","Mandi",109,1700],["Malai Boti","Chicken BBQ",98,900],["Alfredo Pasta","Continental & Chinese",87,1300],["Knafeh","Dessert",76,1000]];
  var rows = top.map(function(p,i){
    return '<tr><td><span class="rank-no">'+(i+1)+'</span></td><td><div class="cell-flex"><span class="thumb" style="background:linear-gradient(135deg,'+tileColor(p[0])+','+tileColor(p[1])+')">'+esc(initials(p[0]))+'</span><span class="nm">'+p[0]+'</span></div></td><td>'+p[1]+'</td><td><b>'+p[2]+'</b></td><td><b>'+rs(p[2]*p[3])+'</b></td></tr>';
  }).join("");
  return head("Top Selling Products","Best sellers · last 30 days <span class='sample-note'>(sample figures)</span>", dateFilter('<button class="btn btn-gold" onclick="toast(\'Ranking refreshed\')">Apply</button>'))
  + '<div class="card">'+tblTools("Search products…")
  + '<div class="tbl-wrap"><table><thead><tr><th>Rank</th><th>Product</th><th>Category</th><th>Qty Sold</th><th>Revenue</th></tr></thead><tbody>'+rows+'</tbody></table></div>'
  + pager("1 to 10","10")+'</div>';
};

PAGES.areasales = function(){
  var rows = AREAS.map(function(a,i){
    var orders = 312 - i*13, rev = orders*(1450 + (i%5)*90);
    return '<tr><td><span class="rank-no">'+(i+1)+'</span></td><td><b>'+a+'</b></td><td>Karachi</td><td>'+orders+'</td><td><b>'+rs(rev)+'</b></td><td style="min-width:130px"><div class="bar"><i style="width:'+Math.max(8,100-i*4.4)+'%"></i></div></td></tr>';
  }).join("");
  return head("Area Wise Sales","Ranked by revenue · Karachi <span class='sample-note'>(sample figures)</span>", dateFilter())
  + '<div class="card">'+tblTools("Search areas…")
  + '<div class="tbl-wrap"><table><thead><tr><th>Rank</th><th>Area</th><th>City</th><th>Orders</th><th>Revenue</th><th>Share</th></tr></thead><tbody>'+rows+'</tbody></table></div>'
  + pager("1 to 20","169 areas")+'</div>';
};

/* ==================== OPERATIONS ==================== */
PAGES.branches = function(){
  return head("Branches","Restaurants under The Stove Club",'<button class="btn btn-gold" onclick="openModal(\'branchModal\')">'+I.plus+' Add New Branch</button>')
  + '<div class="card"><div class="branch-card"><div class="bimg">K</div><div style="flex:1;min-width:260px">'
  + '<div style="display:flex;gap:9px;align-items:center;flex-wrap:wrap"><h3 style="font-size:23px">Karachi</h3><span class="badge b-active">Active</span><span class="badge b-completed">Open Now</span></div>'
  + '<div class="kv"><div><span>Address</span><b>Shop No-16 Block 6 near Ibn-e-Sina Hospital Gulshan-e-Iqbal</b></div><div><span>Phone</span><b>03118135074</b></div><div><span>Hours</span><b>7:00 PM – 2:00 AM</b></div><div><span>Delivery Areas</span><b>169 areas</b></div></div>'
  + '<div style="display:flex;gap:10px;flex-wrap:wrap"><button class="btn btn-gold btn-sm" onclick="go(\'branchdetail\')">View Stats</button><button class="btn btn-line btn-sm" onclick="openModal(\'branchModal\')">'+I.edit+' Edit Branch</button></div>'
  + '</div></div></div>'
  + '<div class="empty-state card" style="margin-top:18px"><div class="big">'+I.branch+'</div><b>One branch, done well</b><p style="margin:5px 0 14px">New branches you open will appear here with their own stats.</p><button class="btn btn-line" onclick="openModal(\'branchModal\')">'+I.plus+' Add New Branch</button></div>';
};
PAGES.branchdetail = function(){
  var rows = ORDERS.slice(0,5).map(function(o){ return '<tr><td><b>#'+o.id+'</b></td><td>'+o.cust+'</td><td><b>'+rs(o.total)+'</b></td><td>'+statusBadge(o.status)+'</td><td>'+o.time+'</td></tr>' }).join("");
  return head("Karachi Branch","Shop No-16 Block 6 near Ibn-e-Sina Hospital Gulshan-e-Iqbal · 03118135074",'<span class="badge b-active" style="font-size:13px;padding:6px 14px">Active · Open Now</span><button class="btn btn-line" onclick="openModal(\'branchModal\')">'+I.edit+' Edit</button><button class="btn btn-ghost" onclick="go(\'branches\')">&larr; All Branches</button>')
  + '<div class="grid g-stats" style="margin-bottom:18px;grid-template-columns:repeat(auto-fit,minmax(190px,1fr))">'
  + statCard(I.money,"","Revenue (Month)","Rs. 5,42,800",'<span class="up">▲ 14%</span> vs last month')
  + statCard(I.orders,"grn","Orders (Month)","312",'38 today')
  + statCard(I.chart,"blu","Avg. Order Value","Rs. 1,740",'<span class="up">▲ 3.8%</span>')
  + statCard(I.pin,"","Areas Served","169",'Delivery from Rs. 100')
  + '</div>'
  + '<div class="card"><h3>Recent Orders — Karachi</h3><p class="sub">Latest orders at this branch</p><div class="tbl-wrap"><table><thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th><th>Time</th></tr></thead><tbody>'+rows+'</tbody></table></div></div>';
};

PAGES.cities = function(){
  return head("Cities","Cities The Stove Club delivers in",'<button class="btn btn-gold" onclick="openModal(\'cityModal\')">'+I.plus+' Create City</button>')
  + '<div class="card">'+tblTools("Search cities…")
  + '<div class="tbl-wrap"><table><thead><tr><th>ID</th><th>City Name</th><th>Areas</th><th>Branches</th><th>Actions</th></tr></thead><tbody>'
  + '<tr><td>1</td><td><div class="cell-flex"><span class="thumb" style="background:var(--green)">K</span><span class="nm">Karachi</span></div></td><td>169</td><td>1</td><td>'+rowActions("editCity()")+'</td></tr>'
  + '</tbody></table></div>'+pager("1 to 1","1")+'</div>';
};
function editCity(){ document.getElementById("cityModalTitle").textContent="Edit City"; document.getElementById("cityName").value="Karachi"; openModal("cityModal"); }

PAGES.areas = function(){
  var rows = AREAS.map(function(a,i){
    var lat=(24.82+((i*37)%28)/100).toFixed(4), lng=(67.02+((i*53)%22)/100).toFixed(4);
    return '<tr><td>'+(301+i)+'</td><td>Karachi</td><td><b>'+a+'</b></td><td>'+lat+', '+lng+'</td><td>'+rowActions("editArea('"+a+"','"+lat+"','"+lng+"')")+'</td></tr>';
  }).join("");
  return head("Areas","169 delivery areas in Karachi",'<button class="btn btn-gold" onclick="openModal(\'areaModal\')">'+I.plus+' Create Area</button>')
  + '<div class="card">'+tblTools("Search areas…")
  + '<div class="tbl-wrap"><table><thead><tr><th>ID</th><th>City</th><th>Area</th><th>Current Location (Lat, Lng)</th><th>Actions</th></tr></thead><tbody>'+rows+'</tbody></table></div>'
  + pager("1 to 20","169")+'</div>';
};
function editArea(name,lat,lng){ document.getElementById("areaModalTitle").textContent="Edit Area"; document.getElementById("areaName").value=name; document.getElementById("areaLat").value=lat; document.getElementById("areaLng").value=lng; openModal("areaModal"); }

PAGES.fees = function(){
  var rows = AREAS.map(function(a,i){
    var fee = 100 + (i%6)*50;
    return '<tr><td>'+(401+i)+'</td><td>Karachi</td><td><b>'+a+'</b></td><td><b>'+rs(fee)+'</b></td><td>'+rowActions("editFee('"+a+"',"+fee+")")+'</td></tr>';
  }).join("");
  return head("Delivery Fees","Per-area delivery charges · 177 rows on the live system",'<button class="btn btn-gold" onclick="openModal(\'feeModal\')">'+I.plus+' Create Fee</button>')
  + '<div class="card">'+tblTools("Search areas…")
  + '<div class="tbl-wrap"><table><thead><tr><th>ID</th><th>City</th><th>Area</th><th>Delivery Fee</th><th>Actions</th></tr></thead><tbody>'+rows+'</tbody></table></div>'
  + pager("1 to 20","177")+'</div>';
};
function editFee(area,fee){ document.getElementById("feeModalTitle").textContent="Edit Delivery Fee"; document.getElementById("feeArea").innerHTML="<option>"+area+"</option>"; document.getElementById("feeVal").value=fee; openModal("feeModal"); }

/* ==================== ENGAGEMENT ==================== */
var REVIEWS = [
 ["Ahmed Raza","0301 2345678",5,"Best karahi in Gulshan, hands down. The white karahi tastes fresh every single time.","15 Dec 2026"],
 ["Fatima Khan","0321 9876543",5,"Mandi was huge and full of flavour. Delivery reached Johar in 40 minutes, still hot.","14 Dec 2026"],
 ["Bilal Hussain","0333 4567890",4,"Paneer Reshmi Handi is a must try. Portions are generous, slightly slow on Friday nights.","13 Dec 2026"],
 ["Ayesha Siddiqui","0300 1122334",5,"Ordered the Classic Platter for a family dinner — everyone loved it. Knafeh for dessert!","12 Dec 2026"],
 ["Usman Tariq","0345 6677889",3,"Food is great but my order took over an hour. Worth it once it arrived.","11 Dec 2026"],
 ["Hira Shahid","0312 3456789",5,"Dynamite chicken + garlic naan = perfect late night combo. My go-to spot now.","10 Dec 2026"]
];
function starsHtml(n){ var s=""; for(var i=1;i<=5;i++) s += i<=n ? "★" : '<span class="off">★</span>'; return '<span class="stars">'+s+'</span>' }
PAGES.reviews = function(){
  var rows = REVIEWS.map(function(r,i){
    return '<tr><td>'+(701+i)+'</td><td><b>'+r[0]+'</b><div class="muted">'+r[1]+'</div></td><td>'+starsHtml(r[2])+'<div class="muted">'+r[2]+'.0 / 5</div></td><td style="max-width:340px">'+r[3]+'</td><td>'+r[4]+'</td>'
    + '<td><label class="switch"><input type="checkbox" '+(i===4?"":"checked")+' onchange="toast(this.checked?\'Review is now visible on the website\':\'Review hidden from the website\')"><span class="tr"></span></label></td>'
    + '<td><button class="icon-btn danger" title="Delete" onclick="askDelete()">'+I.trash+'</button></td></tr>';
  }).join("");
  return head("Reviews","312 customer reviews · average 4.8 / 5 <span class='sample-note'>(sample rows)</span>",'<select class="inp" style="width:auto"><option>All Ratings</option><option>5 Stars</option><option>4 Stars</option><option>3 Stars &amp; Below</option></select>')
  + '<div class="card">'+tblTools("Search by customer or keyword…")
  + '<div class="tbl-wrap"><table><thead><tr><th>ID</th><th>Customer</th><th>Rating</th><th>Review</th><th>Date</th><th>Visibility</th><th>Actions</th></tr></thead><tbody>'+rows+'</tbody></table></div>'
  + pager("1 to 6","312")+'</div>';
};

var CARTS = [
 ["Ahmed Raza","0301 2345678","2 × Chicken White Karahi, 4 × Garlic Naan",4120,"16 Dec 2026, 9:12 PM"],
 ["Mahnoor Asif","0332 2233445","1 × Mutton Mandi, 1 × Soft Drink 1.5L",3250,"16 Dec 2026, 8:47 PM"],
 ["Hamza Iqbal","0301 5566778","1 × Classic Platter, 2 × Knafeh",4150,"15 Dec 2026, 11:26 PM"],
 ["Zainab Fatima","0322 3344556","3 × Chicken Mayo Roll, 1 × Dynamite Fries",1440,"15 Dec 2026, 10:03 PM"],
 ["Ali Nawaz","0308 9988776","1 × Paneer Reshmi Handi, 2 × Chapati",1950,"15 Dec 2026, 9:31 PM"]
];
PAGES.carts = function(){
  var rows = CARTS.map(function(c,i){
    return '<tr><td>'+(901+i)+'</td><td><b>'+c[0]+'</b><div class="muted">'+c[1]+'</div></td><td style="max-width:300px">'+c[2]+'</td><td><b>'+rs(c[3])+'</b></td><td>'+c[4]+'</td>'
    + '<td><button class="btn btn-sm" style="background:rgb(31,122,109);color:#fff" onclick="toast(\'WhatsApp follow-up sent to '+c[0]+' (sample)\')">'+I.wa+' WhatsApp Follow-up</button></td></tr>';
  }).join("");
  return head("Abandoned Carts","Customers who left checkout unfinished — follow up on WhatsApp to recover the sale <span class='sample-note'>(sample rows)</span>","")
  + '<div class="card">'+tblTools("Search by customer or phone…")
  + '<div class="tbl-wrap"><table><thead><tr><th>ID</th><th>Customer</th><th>Items</th><th>Cart Total</th><th>Date / Time</th><th>Recover</th></tr></thead><tbody>'+rows+'</tbody></table></div>'
  + pager("1 to 5","27 carts this week")+'</div>';
};

/* ==================== INTEGRATIONS ==================== */
PAGES.integrations = function(){
  function intCard(letter, color, name, desc, fields){
    var f = fields.map(function(x){
      return '<div class="field"><label>'+x[0]+'</label><input class="inp" placeholder="'+x[1]+'" '+(x[2]?"type=\"password\"":"")+'></div>';
    }).join("");
    return '<div class="card int-card"><div style="display:flex;align-items:flex-start;gap:10px"><div class="ic" style="background:'+color+'">'+letter+'</div><label class="switch" style="margin-left:auto"><input type="checkbox" onchange="toast(\''+name+' \' + (this.checked?\'connected\':\'disconnected\'))"><span class="tr"></span></label></div>'
    + '<h3 style="font-size:18px">'+name+'</h3><p class="sub">'+desc+'</p>'+f
    + '<button class="btn btn-gold btn-sm" onclick="toast(\''+name+' settings saved\')">Save '+name.split(" ")[0]+'</button></div>';
  }
  return head("Integrations","Connect tracking, payments and messaging. Keys are placeholders in this preview — nothing real is stored.","")
  + '<div class="grid g-2">'
  + intCard("f","rgb(46,94,140)","Facebook / Meta Pixel","Track website orders and build ad audiences from Stove Club traffic.",[["Pixel ID","e.g. 123456789012345"]])
  + intCard("G","rgb(185,122,18)","Google Analytics","Measure visits, checkouts and revenue in GA4.",[["Measurement ID","e.g. G-XXXXXXXXXX"]])
  + intCard("S","rgb(107,78,158)","Stripe","Accept card payments online at checkout.",[["Publishable Key","pk_live_…"],["Secret Key","sk_live_…",1]])
  + intCard("W","rgb(31,122,109)","WhatsApp","Order updates and abandoned-cart follow-ups on WhatsApp.",[["WhatsApp Number","e.g. 03118135074"],["API Key","Paste API key",1]])
  + intCard("★","rgb(187,150,31)","Google Reviews","Show Google ratings on the website and pull new reviews in.",[["Google Place ID","e.g. ChIJ…"],["Reviews Page URL","https://g.page/…"]])
  + '<div class="card"><h3 style="font-size:18px">Need another tool?</h3><p class="sub">Delivery partners, loyalty and accounting connectors can be added here in the same card pattern.</p><button class="btn btn-line" onclick="toast(\'Connector catalogue coming with your live build\')">Browse Connectors</button></div>'
  + '</div>';
};


/* ==================== ROUTER / SHELL ==================== */
var currentPage = "dashboard";
var collapsedGroups = {};
function buildNav(){
  var grp = "";
  document.getElementById("mainNav").innerHTML = NAV.map(function(n){
    if(n.g){ grp = n.g; return '<button type="button" class="nav-group'+(collapsedGroups[grp]?" closed":"")+'" onclick="toggleGroup(\''+grp+'\')">'+grp+'<svg class="chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="m6 9 6 6 6-6"/></svg></button>'; }
    if(n.id==="printer"){
      return '<a href="#" data-nav="printer" data-grp="'+grp+'" class="'+(grp&&collapsedGroups[grp]?" grp-hidden":"")+'" onclick="openModal(\'printerModal\');return false;">'+I[n.icon]+'<span>'+n.t+'</span></a>';
    }
    return '<a href="'+(PAGE_FILES[n.id]||"#")+'" data-nav="'+n.id+'" data-grp="'+grp+'" class="'+(currentPage===n.id?"active":"")+(grp&&collapsedGroups[grp]?" grp-hidden":"")+'">'+I[n.icon]+'<span>'+n.t+'</span>'+(n.cnt?'<span class="cnt">'+n.cnt+'</span>':"")+'</a>';
  }).join("");
}
function toggleGroup(g){ collapsedGroups[g] = !collapsedGroups[g]; buildNav(); }
function showView(v){
  var login=document.getElementById("view-login"), app=document.getElementById("app"), pos=document.getElementById("view-pos");
  if(login) login.classList.toggle("on", v==="login");
  if(app) app.style.display = v==="app" ? "flex" : "none";
  if(pos) pos.classList.toggle("on", v==="pos");
  window.scrollTo(0,0);
}
function go(id){
  if(id==="printer"){ openModal("printerModal"); return; }
  if(PAGE_FILES[id]){ location.href = PAGE_FILES[id]; return; }
  location.hash = id;
}
/* Profile page — added with full build */
PAGES.profile = function(){
  return head("My Profile","Account settings for the admin console",'<button class="btn btn-line" onclick="go(\'dashboard\')">&larr; Back to Dashboard</button>')
  + '<div class="grid g-2"><form class="card" onsubmit="event.preventDefault();toast(\'Profile saved\')"><h3>Profile Details</h3><p class="sub">How you appear across the admin</p>'
  + '<div style="display:flex;gap:16px;align-items:center;margin-bottom:18px"><span class="avatar" style="width:64px;height:64px;font-size:20px;min-height:64px">EM</span><div><b>Esharib Malik</b><div class="muted">Owner · Karachi Branch</div><button type="button" class="btn btn-line btn-sm" style="margin-top:6px" onclick="toast(\'Avatar picker would open here (sample)\')">Change Photo</button></div></div>'
  + '<div class="form-2"><div class="field"><label>Full Name</label><input class="inp" value="Esharib Malik"></div><div class="field"><label>Phone</label><input class="inp" value="0311 8135074"></div></div>'
  + '<div class="field"><label>Email</label><input class="inp" value="admin@thestoveclub.com.pk"></div>'
  + '<div class="field"><label>Role</label><select class="inp"><option>Owner / Admin</option><option>Manager</option><option>Counter Staff</option></select></div>'
  + '<button class="btn btn-gold" type="submit">Save Profile</button></form>'
  + '<form class="card" onsubmit="event.preventDefault();toast(\'Password updated (sample)\')"><h3>Change Password</h3><p class="sub">Keep the admin secure — use a strong password</p>'
  + '<div class="field"><label>Current Password</label><input class="inp" type="password" placeholder="••••••••"></div>'
  + '<div class="field"><label>New Password</label><input class="inp" type="password" placeholder="••••••••"></div>'
  + '<div class="field"><label>Confirm New Password</label><input class="inp" type="password" placeholder="••••••••"></div>'
  + '<button class="btn btn-green" type="submit">Update Password</button>'
  + '<hr style="border:0;border-top:1px solid var(--line2);margin:22px 0"><h3 style="font-size:17px">Session</h3><p class="sub">Signed in on this device · Karachi</p><button type="button" class="btn btn-line" onclick="location.href=\'login.html\'">Log Out</button></form></div>';
};
PAGES.signedout = function(){
  return '<div class="card placeholder"><div class="pic">'+I.dash+'</div><h2>You&rsquo;re signed out</h2><p>You have been signed out of The Stove Club admin. Sign back in whenever you are ready for the next service.</p><button class="btn btn-gold" onclick="location.href=\'login.html\'">Go to Sign In</button> <button class="btn btn-line" onclick="go(\'dashboard\')">Back to Dashboard</button></div>';
};
var BUILT_PAGES = { dashboard:true, orders:true, categories:true, subcategories:true, products:true, "product-form":true, today:true, revenue:true, executive:true, topselling:true, areasales:true, branches:true, branchdetail:true, cities:true, areas:true, fees:true, integrations:true, reviews:true, carts:true, profile:true, signedout:true };
function placeholderPage(){
  var t = TITLES[currentPage] || [currentPage,""];
  var navItem = null;
  NAV.forEach(function(n){ if(n.id===currentPage) navItem = n; });
  var icon = navItem && I[navItem.icon] ? I[navItem.icon] : I.dash;
  return '<div class="card placeholder"><div class="pic">'+icon+'</div><h2>'+t[0]+'</h2><p>This screen is part of the full admin build.</p><button class="btn btn-gold" onclick="go(\'dashboard\')">Back to Dashboard</button></div>';
}
function renderPage(){
  var host = document.getElementById("pageHost");
  host.innerHTML = '<section class="page active">'+(BUILT_PAGES[currentPage] && PAGES[currentPage] ? PAGES[currentPage]() : placeholderPage())+'</section>';
  var t = TITLES[currentPage] || ["The Stove Club",""];
  document.getElementById("topTitle").textContent = t[0];
  document.getElementById("topCrumb").textContent = t[1];
  buildNav();
  if(currentPage==="product-form"){
    document.getElementById("addonList").innerHTML = repRow("Extra Cheese","150")+repRow("Extra Raita","60");
    document.getElementById("variantList").innerHTML = repRow("Half","1050")+repRow("Full","1900");
    addDrinkRow();
  }
  document.getElementById("sidebar").classList.remove("open");
  document.getElementById("scrim").classList.remove("on");
}
function route(){
  var page = document.body.getAttribute("data-page") || "dashboard";
  if(page==="login"){ showView("login"); return; }
  if(page==="pos"){ showView("pos"); if(typeof renderPOS==="function") renderPOS(); return; }
  showView("app");
  currentPage = page;
  renderPage();
}


/* ==================== MODALS / TOASTS ==================== */
function openModal(id){
  var scrim = document.getElementById("modalScrim");
  scrim.querySelectorAll(".modal").forEach(function(m){ m.hidden = m.getAttribute("data-modal")!==id; });
  scrim.classList.add("open");
  document.getElementById("avatarMenu").classList.remove("open");
}
function closeModals(){ document.getElementById("modalScrim").classList.remove("open"); }
on("modalScrim","click", function(e){ if(e.target===this) closeModals(); });
document.querySelectorAll("[data-close]").forEach(function(b){ b.addEventListener("click", closeModals); });
document.addEventListener("keydown", function(e){ if(e.key==="Escape"){ closeModals(); } if(e.key==="F2"){ var s=document.getElementById("posSearch"); if(s && document.getElementById("view-pos").classList.contains("on")){ e.preventDefault(); s.focus(); } } });
function askDelete(msg){
  if(msg) document.getElementById("deleteMsg").textContent = msg;
  openModal("deleteModal");
}
function toast(msg, kind){
  var t = document.createElement("div");
  t.className = "toast"+(kind==="err"?" err":"");
  t.innerHTML = '<span class="tk">'+I.check+'</span><span>'+msg+'</span>';
  document.getElementById("toasts").appendChild(t);
  setTimeout(function(){ t.style.opacity="0"; t.style.transition="opacity .3s"; setTimeout(function(){ t.remove(); },320); }, 3400);
}

/* store availability */
function saveStore(){
  var on = document.getElementById("storeToggle").checked;
  var pill = document.getElementById("storePill");
  pill.className = "status-pill "+(on?"open":"closed");
  document.getElementById("storePillTxt").textContent = on ? "Store Open" : "Store Closed";
  toast(on ? "Store is now OPEN — accepting orders" : "Store is now CLOSED");
  closeModals();
}
on("storePill","click", function(){
  document.getElementById("storeStateTxt").textContent = document.getElementById("storeToggle").checked ? "Store is Open" : "Store is Closed";
  openModal("storeModal");
});
on("storeToggle","change", function(){
  document.getElementById("storeStateTxt").textContent = this.checked ? "Store is Open" : "Store is Closed";
});

/* ==================== ORDER DETAIL ==================== */
function openOrder(id){
  var o = ORDERS.find(function(x){ return x.id===id }); if(!o) return;
  document.getElementById("odTitle").textContent = "Order #"+o.id;
  var badge = document.getElementById("odStatusBadge");
  badge.textContent = o.status; badge.className = "badge b-"+o.status.toLowerCase();
  var sub = o.items.reduce(function(s,x){return s+x.q*x.p},0);
  var rows = o.items.map(function(x){
    return '<tr><td><b>'+esc(x.n)+'</b><div class="muted">No addons</div></td><td>'+x.q+'</td><td>'+rs(x.p)+'</td><td><b>'+rs(x.q*x.p)+'</b></td></tr>';
  }).join("");
  document.getElementById("odBody").innerHTML =
    '<div class="kv"><div><span>Customer</span><b>'+o.cust+'</b></div><div><span>Phone</span><b>'+o.phone+'</b></div><div><span>Date &amp; Time</span><b>16 Dec 2026, '+o.time+'</b></div>'
    + '<div><span>Delivery Address</span><b>'+o.addr+'</b></div><div><span>Order Type</span><b>'+o.type+'</b></div><div><span>Source</span><b>'+o.src+'</b></div>'
    + '<div><span>Payment Method</span><b>'+o.pay+'</b></div><div><span>Payment Status</span><b>'+(o.pay==="Online"?"Paid":"Pay on delivery")+'</b></div></div>'
    + '<div class="tbl-wrap"><table style="min-width:0"><thead><tr><th>Item</th><th>Qty</th><th>Price</th><th>Line Total</th></tr></thead><tbody>'+rows+'</tbody></table></div>'
    + '<div style="max-width:320px;margin:16px 0 0 auto">'
    + '<div class="rep-row"><span style="flex:1;color:var(--ink2)">Subtotal</span><b>'+rs(sub)+'</b></div>'
    + '<div class="rep-row"><span style="flex:1;color:var(--ink2)">Delivery Fee</span><b>'+rs(150)+'</b></div>'
    + '<div class="rep-row"><span style="flex:1;color:var(--ink2)">Discount</span><b>Rs. 0</b></div>'
    + '<div class="rep-row" style="font-size:16.5px"><span style="flex:1"><b>Grand Total</b></span><b>'+rs(o.total)+'</b></div></div>'
    + '<div class="field" style="margin-top:18px"><label>Update Status</label><select class="inp" id="odStatusSel">'+STATUSES.map(function(s){return "<option"+(s===o.status?" selected":"")+">"+s+"</option>"}).join("")+'</select></div>';
  openModal("orderModal");
}

/* ==================== POS ==================== */
var bill = {}; /* dish name -> {d, q} */
var posCat = "All";
function renderPOS(){
  var cats = ["All"].concat(CATS.slice(0,15));
  document.getElementById("posChips").innerHTML = cats.map(function(c){
    return '<button class="chip'+(posCat===c?" active":"")+'" onclick="setPosCat(\''+esc(c).replace(/'/g,"\\'")+'\')">'+esc(c)+'</button>';
  }).join("");
  var sel = document.getElementById("posCatSel");
  sel.innerHTML = cats.map(function(c){ return "<option"+(posCat===c?" selected":"")+">"+esc(c)+"</option>" }).join("");
  var q = (document.getElementById("posSearch").value||"").toLowerCase();
  var grid = DISHES.filter(function(d){ return (posCat==="All"||d.c===posCat) && d.n.toLowerCase().indexOf(q)>-1 });
  document.getElementById("posGrid").innerHTML = grid.length ? grid.map(function(d){
    return '<button class="dish" onclick="addToBill(\''+esc(d.n).replace(/'/g,"\\'")+'\')"><span class="art" style="background:linear-gradient(135deg,'+tileColor(d.n)+','+tileColor(d.c)+')">'+esc(initials(d.n))+'</span><span class="db"><span class="cat">'+esc(d.c)+'</span><b>'+esc(d.n)+'</b><span class="pr"><b>'+rs(d.p)+'</b><span class="add">+</span></span></span></button>';
  }).join("") : '<p style="color:var(--ink3)">No dishes match your search.</p>';
  renderBill();
}
function setPosCat(c){ posCat=c; renderPOS(); }
on("posCatSel","change", function(){ setPosCat(this.value); });
on("posSearch","input", renderPOS);
function addToBill(name){
  var d = DISHES.find(function(x){ return x.n===name }); if(!d) return;
  if(!bill[name]) bill[name] = {d:d, q:0};
  bill[name].q++; renderBill();
}
function chQty(name, delta){
  if(!bill[name]) return;
  bill[name].q += delta;
  if(bill[name].q<=0) delete bill[name];
  renderBill();
}
function rmBill(name){ delete bill[name]; renderBill(); }
function billTotals(){
  var count=0, total=0;
  Object.keys(bill).forEach(function(k){ count+=bill[k].q; total+=bill[k].q*bill[k].d.p; });
  return {count:count, total:total};
}
function renderBill(){
  var host = document.getElementById("billItems");
  var keys = Object.keys(bill);
  if(!keys.length){
    host.innerHTML = '<div class="bill-empty">Bill is empty.<br>Tap a dish to start an order.</div>';
  } else {
    host.innerHTML = keys.map(function(k){
      var b = bill[k];
      return '<div class="bill-row"><div class="bi"><b>'+esc(b.d.n)+'</b><span>'+rs(b.d.p)+' each</span></div>'
      + '<div class="qty"><button onclick="chQty(\''+esc(k).replace(/'/g,"\\'")+'\',-1)">−</button><b>'+b.q+'</b><button onclick="chQty(\''+esc(k).replace(/'/g,"\\'")+'\',1)">+</button></div>'
      + '<b style="min-width:76px;text-align:right">'+rs(b.q*b.d.p)+'</b><button class="rm" title="Remove" onclick="rmBill(\''+esc(k).replace(/'/g,"\\'")+'\')">&times;</button></div>';
    }).join("");
  }
  var t = billTotals();
  document.getElementById("billCount").textContent = t.count+" item"+(t.count===1?"":"s");
  document.getElementById("billTotal").textContent = rs(t.total);
}
document.querySelectorAll("#billType .pill").forEach(function(p){
  p.addEventListener("click", function(){ document.querySelectorAll("#billType .pill").forEach(function(x){x.classList.remove("active")}); p.classList.add("active"); });
});
on("holdBtn","click", function(){
  if(!Object.keys(bill).length){ toast("Add a dish before holding the order","err"); return; }
  bill={}; renderBill(); toast("Order held — find it under Held Orders");
});
on("payBtn","click", function(){
  var t = billTotals();
  if(!t.count){ toast("Bill is empty — add a dish first","err"); return; }
  var type = document.querySelector("#billType .pill.active").textContent;
  var pay = document.getElementById("billPay").value;
  bill={}; renderBill();
  toast("Order placed · "+type+" · "+pay+" · "+rs(t.total)+" — sent to kitchen");
});
function tickClock(){
  if(!document.getElementById("posClock")) return;
  try{
    var s = new Date().toLocaleString("en-GB",{timeZone:"Asia/Karachi",weekday:"short",hour:"numeric",minute:"2-digit",second:"2-digit",hour12:true});
    document.getElementById("posClock").textContent = s+" PKT";
  }catch(e){ document.getElementById("posClock").textContent = new Date().toLocaleTimeString(); }
}
setInterval(tickClock, 1000); tickClock();

/* ==================== SHELL EVENTS ==================== */
on("hambBtn","click", function(){
  document.getElementById("sidebar").classList.add("open");
  document.getElementById("scrim").classList.add("on");
});
on("scrim","click", function(){
  document.getElementById("sidebar").classList.remove("open");
  this.classList.remove("on");
});
on("avatarBtn","click", function(e){
  e.stopPropagation();
  document.getElementById("avatarMenu").classList.toggle("open");
});
document.addEventListener("click", function(e){
  if(!e.target.closest(".avatar-wrap")) document.getElementById("avatarMenu").classList.remove("open");
});
on("logoutBtn","click", function(){ document.getElementById("avatarMenu").classList.remove("open"); location.href="login.html"; toast("Signed out — see you at 7 PM"); });
on("bellBtn","click", function(e){
  e.stopPropagation();
  document.getElementById("notifMenu").classList.toggle("open");
  document.getElementById("avatarMenu").classList.remove("open");
});
document.addEventListener("click", function(e){
  if(!e.target.closest(".bell-wrap")) document.getElementById("notifMenu").classList.remove("open");
});
on("loginForm","submit", function(e){ e.preventDefault(); location.href="dashboard.html"; toast("Welcome back — store is open"); });
on("globalSearch","keydown", function(e){
  if(e.key==="Enter"){ e.preventDefault(); var q=this.value.toLowerCase();
    if(q.indexOf("order")>-1) go("orders"); else if(q.indexOf("categor")>-1) go("categories");
    else if(q.indexOf("product")>-1||q.indexOf("dish")>-1) go("products"); else if(q.indexOf("area")>-1) go("areas");
    else if(q.indexOf("revenue")>-1) go("revenue"); else if(q.indexOf("review")>-1) go("reviews");
    else toast("Try: orders, products, areas, revenue, reviews"); }
});
/* fill modal selects */
setHTML("subcatParent", CATS.map(function(c){return "<option>"+esc(c)+"</option>"}).join(""));
setHTML("feeArea", AREAS.map(function(a){return "<option>"+a+"</option>"}).join(""));

route();
