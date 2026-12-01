import os
HERE=os.path.dirname(os.path.abspath(__file__))
import base64,re
s=open(os.path.join(HERE,'knistern.html')).read()
def rep(a,b):
    global s
    assert s.count(a)==1,(s.count(a),a[:90]);s=s.replace(a,b)
# eingebettete Schriften statt Google Fonts
F=os.path.join(HERE,'..','online-verkauf','fonts')+'/'
ff=[("Fraunces",w,st,f"fraunces-latin-{w}-{st}.woff2") for w in (500,600) for st in ("normal","italic")]+[("Plus Jakarta Sans",w,"normal",f"plus-jakarta-sans-latin-{w}-normal.woff2") for w in (400,600,700,800)]
css="<style>\n"+"\n".join(f'@font-face{{font-family:"{n}";font-style:{st};font-weight:{w};font-display:swap;src:url(data:font/woff2;base64,{base64.b64encode(open(F+f,"rb").read()).decode()}) format("woff2")}}' for n,w,st,f in ff)+"\n</style>"
rep('''<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;1,9..144,500;1,9..144,600&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">''',css)
rep('const CFG={gate:false,age:false,legal:false,pwa:false,','const CFG={gate:false,age:true,legal:false,pwa:false,')
# Lizenzname im Kopf
rep('''      <div class="btns" style="max-width:360px"><button id="introB">So funktioniert es</button></div>''','''      <p class="kicker" id="licName" hidden style="margin-top:12px"></p>
      <div class="btns" style="max-width:360px"><button id="introB">So funktioniert es</button></div>''')
# Lizenz-Overlay ganz oben
rep('''<div class="ov" id="ov" hidden>''','''<div class="ov" id="licOv" hidden style="z-index:30"><div class="box"><h2 id="licT">Lizenz</h2><div id="licB"></div></div></div>
<div class="ov" id="ov" hidden>''')
# Prüfung und Start
rep('''if(CFG.age&&!load("age",0))$("ageOv").hidden=false;
else if(!load("intro",0))intro();''','''/* ---------- Lizenz der E-Mail-Fassung ---------- */
const LICENSE=/*LIC*/null/*LIC*/,PUBKEY=/*PUB*/null/*PUB*/;
const rcode=n=>Array.from(crypto.getRandomValues(new Uint8Array(n)),x=>"ABCDEFGHJKLMNPQRSTUVWXYZ23456789"[x%32]).join("");
const b64u2b=s=>Uint8Array.from(atob(s.replace(/-/g,"+").replace(/_/g,"/")+"===".slice((s.length+3)%4)),c=>c.charCodeAt(0));
async function sigOK(p,s){try{const k=await crypto.subtle.importKey("jwk",PUBKEY,{name:"ECDSA",namedCurve:"P-256"},false,["verify"]);return await crypto.subtle.verify({name:"ECDSA",hash:"SHA-256"},k,b64u2b(s),new TextEncoder().encode(p))}catch(e){return false}}
function licShow(t,html){$("licT").textContent=t;$("licB").innerHTML=html;$("licOv").hidden=false}
function startUI(){if(CFG.age&&!load("age",0))$("ageOv").hidden=false;else if(!load("intro",0))intro()}
async function licCheck(){
  if(!LICENSE||!PUBKEY){licShow("Vorlage","<p>Diese Datei ist die Vorlage und noch keinem Käufer zugeordnet. Bitte mit dem Lizenzgenerator eine persönliche Datei erstellen.</p>");return false}
  if(!(self.crypto&&crypto.subtle)){licShow("Browser nicht unterstützt","<p>Bitte die Datei mit einem aktuellen Chrome, Edge, Firefox oder Safari öffnen.</p>");return false}
  if(!await sigOK(LICENSE.p,LICENSE.s)){licShow("Datei verändert","<p>Diese Datei wurde nachträglich verändert und kann nicht gestartet werden. Bitte wende dich an den Verkäufer.</p>");return false}
  const d=JSON.parse(LICENSE.p);
  $("licName").textContent="Lizenziert für "+d.n;$("licName").hidden=false;
  if(!d.a)return true;
  let dev=load("dev8",null);if(!dev){dev=rcode(8);save("dev8",dev)}
  const act=load("act_"+d.i,null);
  if(act&&await sigOK(`act|${d.i}|${dev}`,act))return true;
  const code=`KN-${d.i.slice(0,4)}-${d.i.slice(4)}-${dev.slice(0,4)}-${dev.slice(4)}`;
  licShow("Einmalige Aktivierung",`<p>Hallo ${esc(d.n)}, bevor es losgeht, wird Knistern auf diesem Gerät einmal aktiviert.</p><p class="hint">Dein Gerätecode:</p><p class="serif" style="font-size:22px;user-select:all;margin:0">${code}</p>
   <div class="btns"><button id="licCopy">Gerätecode kopieren</button></div>
   <p class="hint">Schicke diesen Code per Mail an ${esc(d.s||"den Verkäufer")}. Du bekommst einen Aktivierungscode zurück und fügst ihn hier ein.</p>
   <label><span class="lab">Aktivierungscode</span><textarea id="licIn" style="min-height:90px" spellcheck="false"></textarea></label>
   <div class="btns"><button class="main" id="licGo">Aktivieren</button></div><p class="hint" id="licMsg" role="alert"></p>`);
  $("licCopy").onclick=async()=>{try{await navigator.clipboard.writeText(code);$("licMsg").textContent="Gerätecode kopiert."}catch(e){$("licMsg").textContent="Bitte den Code markieren und kopieren."}};
  $("licGo").onclick=async()=>{const s=$("licIn").value.replace(/\\s/g,"");
    if(await sigOK(`act|${d.i}|${dev}`,s)){save("act_"+d.i,s);$("licOv").hidden=true;confetti();chime();startUI()}
    else $("licMsg").textContent="Dieser Aktivierungscode passt nicht zu diesem Gerät. Bitte genau kopieren."};
  return false;
}
licCheck().then(ok=>{if(ok)startUI()});''')
open(os.path.join(HERE,'..','email-verkauf','vorlage.html'),'w').write(s)
print("template", len(s))
