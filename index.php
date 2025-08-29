<?php 
/**
 * CEP UR Busogo Campus - Main Homepage
 * Features daily updates, sermons, gallery, and community comments
 */
session_start();
require_once 'config.php';

// Simple database connection
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
?>


<!DOCTYPE html>
<html lang="rw">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CEP UR Busogo Campus</title>
  <link rel="stylesheet" href="CEPU.css" />
  <!-- jQuery (needed for comments) -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head> 
<body>

  <!-- HEADER -->
  <header>
    <h1>CEP UR Busogo Campus</h1>
  </header>

  <!-- NAVIGATION -->
  <nav>
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="about.html">About</a></li>
      <li><a href="services.html">Services</a></li>
      <li><a href="contact.html">Contact</a></li>
      <li><a href="admin_login.php">Admin</a></li>
      <li><a href="#gallery" class="nav-link">gallery</a></li>
    </ul>
  </nav>

  <!-- MAIN CONTENT -->
  <div class="container">
    <!-- SIDEBAR -->
    <aside>
      <h2>Welcome!</h2>
      <img src="tuto.gif" alt="Tutorial illustration" />
      <img src="logos.png" alt="Logos" />

      <h3>YouTube channel</h3>
      <ul>
        <li><a href="https://www.youtube.com/@CEPURBUSOGO">CEP UR BUSOGO</a></li>
        <li><a href="https://www.youtube.com/@umurinzichoircep-urbusogo7994">UMURINZI Choir</a></li>
        <li><a href="https://www.youtube.com/@choraleyakini">YAKIN Choir</a></li>
        <li><a href="https://www.youtube.com/watch?v=rWf--WoB45g&t=2317s">Nta mwuka wera Ubukristo ntibushoboka</a></li>
      </ul>

      <h1>IJAMBO RY'IMANA Muri CEP UR CAVM Busogo Campus Kuwa 04.05.2025</h1>
      <p><strong>INTEGO:</strong> NTA MWUKA WERA UBU KRISTO NTIBUSHOBOKA</p>
      <img src="0527-Cover.jpg" alt="0527-Cover" />
      <p><strong>UMWIGISHA:</strong> Clement MUGANZA</p>

      <h3>📓 Ahotwasomye:</h3>
      <p><strong>📖 Ibyak 1:3-8 <br> 📖 Matayo 13:22, 13:23</strong></p>

      <p>Yabateranirije hamwe abategeka kutava I yerusalemu <br>
      ✍️ Yesu akivuka kumyaka 12 yarigaragaje, ajya murusengero afata umuzingo abantu bose (abakuru n’abatambyi ) bateranye.
      ✍️ Mumategeko y’abayuda ntamuntu wakoraga umurimo ngo wandikwe atarageza imyaka 30
      ✍️ Bamureze kwigereranya, Kwica isabato,………….. (Matayo 27)
      ✍️ Inkuru ya Yesu yasakaye hose bibageraho ko yazutse kandi icyo gihe nta tangazamakuru ryariho (Matayo 28)
      ✍️ Amaze kubabazwa ababonekera ari muzima, yabategetse kutava I Yerusalumu bateranira hamwe bose abariho bamurindirira
      Igihe cy’abisirayeli uko bayoborwaga
      1.Umwami, Umutambyi & Umuhanuzi.</p>

      <p class="has-more">
        <span class="moreText">
• Iyo abantu bazanye ubwenge n’ubucakura buturutse kuri satani bwo kurwanya Imana nayo Ihita ikora ubushake bwayo ikaburizamo iyo migambi mibi.
• Samuel amaze kwimika Dawidi yarishimye cyane kuko yari abonye umuntu ufite umutima umeze nkuko Imana ishaka,.....
• (Genesis 49:10) iri n’isezerano Imana yabonye cyera Dawidi atarajya kungoma<br/>
• Umwami yerobowamu yanze kumvira Inama z’abasaza ahubwo akurikiza inama z’abasore baramushuka,.................
• Icyo gihe ubwami 19 bwose bw’amajyaruguru bwabayeho ntamwami numwe wigeze uba muzima ngo yemere uko Imana imuyobora
• Ubwami bwamajyepfo bwari bwayobowe n’abami 20 (Hagiye habaho abami bagiye bayobora neza like Hoseya, Yehoshafati,..............)
• Igihe cyarageze babuloni itwara ibikoresho byose byo munzu y’Imana,.....
• Imana ntawuburizamo umugambo wayo ngo bikunde ba mechack, saduraka,............ bakomeje 

Annah na simeon n’abantu babaga mucyumba cyo hejuru , bahoraga binginga bategereje kugaruka kwa Yesu krsito.
Yesu aravuka arakura, arabahamagara ariko bamwe ntibamumenya, icyakora abamwemeye bose bakizera izina rye yabahaye ubushobozi bwo kuba abana b’Imana.(John 1:10-12)
✍️ Kuba Imana itaduha impano zose si uko itazifite ahubwo nuko zitadukwira i.e: ibishaka ko tubanza kugwiza Imbaga zo Gutwara /guheka intwaro z’Imana zose.
✍️ Abigishwa ba Yesu, hari igihe cyageze batakaza ukwizera bisubirira kuroba,....
✍️ YESU amaze kuzuka inkuru ibageraho bose bati yazutse

✍️ Amaganya Y’iyi Si Nibihendo Byayo Niyo aniga ijambo ntirikure kandi niyo atuma umuntu atuzura Umwuka wera.
✍️ Amasengesho yose wasenga ntiyakuraho amaganya y’iyi si, niyompamvu abakera byagiye bibananira i.e: icyo wakora n’ugusaba Imana imbaraga z’umwuka wera ukiga kubana nayo.
✍️ Umugenzi nyamugenzi asabwa kutagendera hasi ahubwo akegera hejuru akava mu kirere cyinaha akangera hejuru cyane aho abasha kurusha imbaraga amaganya y’iyi si. 
✍️ Iyo wageze hejuru Amaganya y’iyi si urayafata ukayasubiza hasi ndafashijwe hallelujah 🙌.
✍️ Ntabwo ari Impano gusa guhanura,....) ahubwo N’imbaraga tugendana turi muri class,murugo, mukazi............)
✍️ Iyo ugendera hejuru haraho ugera ubumara bwinzoka ntibugire icyo bugutwara
Umusozo: Ntamwuka wera ubu kristo ntibushoboka 
Intu 1:8 ( Icyakora muzahabwa imbaraga Umwuka Wera nabamanukira, kandi muzaba abagabo bo kumpamya i Yerusalemu n'i Yudaya yose n'i Samariya, no kugeza ku mpera y'isi.” )
Dufite byinshi bigenda bidutsikamira (ibigeragezo ndetse n’ibyaha bitwiziringiraho) ariko iyo turi kugendera mu kirere cyo hejuru tubasha kubitsikamira tukabigendera hejuru ntibigire ucyo bidutwara.
        </span>
      </p>
      <button class="readMoreBtn">Read More</button>
    </aside>

    <!-- MAIN -->
    <main>
      <img src="logo.jpg" alt="CEP UR Busogo logo" />
      <h2>Ijambo ry'Imana muri CEP UR CAVM BUSOGO Campus</h2>

      <p><strong>Therm:</strong> Ubuzima bw'Umwuka mumaraso yagisore.</p>
      <img src="youtube%20thumb.png" alt="YouTube thumbnail" />
      <p><strong>UMWIGISHA:</strong> NSANZURWIMO Anastas</p>

      <h3>📓 Ahotwasomye:</h3>
      <p><strong>📖 Zaburi 119:9-16</strong></p>

      <p>Bana banjye reka mbabwire ibinu sibyabindi satani yarahagurutse arakora ubutitsa.</p>

      <h3>🧏 Hari virus zirindwi (7) zugarije urubyiruko muri rusange</h3>
      <ol>
        <li>Ikoranabuhanga</li>
        <li>Amarari (reality sexual)</li>
        <li>Ibiyobyabwenge</li>
        <li>Ibisindisha</li>
        <li>Ubunebwe butuma twumva ko Ubuzima bwacu bushingiye kumahirwe</li>
        <li>Ikinyoma cyo kuvuga ko urubyiruko ari imbaraga gusa</li>
        <li>Amatunda y’agakiza bababeshya (amanota, amazu, nibindi)</li>
      </ol>

      <p>✍️ Yesu yaje ajye gutanga ubugingo...</p>

      <h3>✍️ Ibintu 4 byagufasha kweza inzira yawe</h3>
      <ol>
        <li>Kwitondera uburyo bwo guhitamo</li>
        <li>Imana irashaka kumenya ko uyikunda</li>
        <li>Imana irashaka kugendana nawe</li>
        <li>Kwirinda kwibaza ibibazo ku Mana</li>
      </ol>

      <p class="has-more">
        <span class="moreText">
YESU yaje ibyinshi biriho hariho abanyabwenge mubinu byinshi : ubwubatsi, ubumenyi( kuvumbura) 
🧏 Yesu yaje ajegutanga ubugingo
✍️ Murwanda habaho gahunda yagirinka Ese baguha Inka ugashima amashyi ya special?
✍️ ibintu 4 byagufasha kweza inzira yawe
🧏1. Kwitondera uburyo bwo guhitamo 
🧏imbogamizi zo kudahitamo 
1. urungabangabo : umurokore akwiye gusohoka murungabangabo bakamenyako ukijijwe cg udakijijwe  Ubuzima bwumuntu namahitamo
2. Kwitwa umukristo ariko ukagira inshuti zamoko yombi.   Abakristo naba n'abapagani Kandi Bose ukabaha Umutima wawe
🧏 ikibabaje nuko turikurimbana ibitizanyo
Ibintu 2 twahawe twigengaho
1  Guhitamo
2. Iherezo 
✍️ ikibabaje nuko turwanira Inizanyo isi Ni intizanyo
Ibyo byombi   Guhitamo nibyiza tubigereranye  iyo igiti gitemwe mumizi kigakomeza kumva ntakibazo nyamara kirikurimbuka kuko imbuto nyinshi zifasha ikikibiri gusa ukumva nibyiza nyamara iyaba wahumukaga. 
🧏2. Imana irashaka kumenya neza ko niba uyikunda urukundo ruvuye kumutima.
Warabivuze ariko nibiri kumutima 
🧏 Ibyahishuwe 3:20

 Dore mpagaze ku rugi ndakomanga. Umuntu niyumva ijwi ryanjye agakingura urugi, nzinjira iwe dusangire.’.     Imana yaremye Umutima wawe ariko igusaba ko wayikingurira kugirango imenye ko uyikunda
Imana yahamagaye Abraham iramubwira iti impa Umwana wawe wikinege imubwira ko amujyana imoriya  Imana yashakaga kumenya neza ko ayikunda.
🧏3.  Imana irashaka kugendana nawe.
 Kugendana n'Imana dukuramo iki? 
1. tubonamo iyimigisha ( Imigani 10:22 Umugisha Uwiteka atanga uzana ubukire, Kandi nta mubabaro yongeraho.).         Hari ibyo twita imigisha nyamara atarimo amahoro
2. Iyo tugendanye n'Imana ibibi ibigira ibyiza
3. kugendana n'Imana bidushoboza kujya mu'ijuru ijuru iyo Imana irifunguye kubwawe nawarikinga Yesu amaze kubatizwa ijuru ryarakingutse Imana iramuhamya. icyama ijuru rikabakingurukira.
 4. kugendana n'Imana bidushoboza kujyera mwijuru.
ubukristo n'inshingano:.     1.Luka 6:27-38

 “Ariko ndababwira mwebwe abumva, mukunde abanzi banyu, mugirire neza ababanga, 28.mwifurize neza ababavuma, musabire ababangiriza........                                   2.kubabarira abaaguhemukiye (matayo18:21-35). twababariwe umwenda Muni atwe tugomba kubabarira.                                              3.kugaburira umwanzi.                        4.kwihanganira ibikugerageza  : kugeza imeruka 5. gukundana rwa agape (rutagira uburyarya):  6.kurebesha amaso yo kwizera: turebeshe kwizera hirya yimisozi turebe ibiri mwijuru 7.kutarambirwa gukora ibinu byiza 
🧏4. Kwirinda kwibaza ibibazo kumana.
✍️ bibiliya ivugako ibyo ikora byose ibikora neza : wikibaza kumuna ahubwo mubibahobyose muhore mushema kuko ibyo itwifuzaho atibyiza.
        </span>
      </p>
      <button class="readMoreBtn">Read More</button>

      <p>Ushobora gukomeza wumva ubu butumwa
        <a href="https://www.youtube.com/watch?v=merHjUarFWU&t=397s">hano</a>.
      </p>
    </main>
  </div>

  <!-- DAILY UPDATES SECTION -->
  <section id="updates">
    <h2>📅 Daily Updates</h2>
   <?php
if ($conn && !$conn->connect_error) {
        // Create table if needed
        $conn->query("CREATE TABLE IF NOT EXISTS updates (
            id INT AUTO_INCREMENT PRIMARY KEY,
            update_text TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        
        $result = $conn->query("SELECT update_text, created_at FROM updates ORDER BY created_at DESC LIMIT 5");

    if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $date = htmlspecialchars(date('M j, Y', strtotime($row['created_at'])), ENT_QUOTES, 'UTF-8');
                $text = htmlspecialchars($row['update_text'], ENT_QUOTES, 'UTF-8');
                echo "<div class='update-item'><strong>$date</strong>: $text</div>";
        }
    } else {
        echo "<p>No updates yet.</p>";
    }
} else {
        echo "<p>Updates temporarily unavailable.</p>";
}
?>
  </section>

  <!-- GALLERY -->
  <section id="gallery">
    <h2>📸 Our Church Moments</h2>
    <div class="slider">
      <button class="prev" aria-label="Previous image">&#10094;</button>
      <img src="CEP%20UR-BUSOGO-241.JPG" alt="Featured" id="slider-img">
      <button class="next" aria-label="Next image">&#10095;</button>
    </div>

    <!-- Hidden list used by JS -->
    <div class="gallery" aria-hidden="true">
      <img src="Am23.png" alt="Am23">
      <img src="CEP%20UR-BUSOGO-237.JPG" alt="Komite Nyobozi">
      <img src="CEP%20UR-BUSOGO-239.JPG" alt="Mwarakoze">
      <img src="Screenshot%202025-08-04%20174441.png" alt="Special service">
      <img src="CEP%20UR-BUSOGO-182.JPG" alt="Service">
      <img src="CEP%20UR-BUSOGO-189.JPG" alt="Service">
      <img src="CEP%20UR-BUSOGO-202.JPG" alt="Komite Nyobozi">
      <img src="CEP%20UR-BUSOGO-220.JPG" alt="Mwarakoze">
      <img src="CEP%20UR-BUSOGO-223.JPG" alt="Special service">
      <img src="CEP%20UR-BUSOGO-226.JPG" alt="Special service">
      <img src="CEP%20UR-BUSOGO-237.JPG" alt="Special service">
    </div>
  </section>



  <!-- COMMENTS SECTION -->
  <footer>
    <section id="commentsSection">
      <h2>💬 Community Comments</h2>
      
      <!-- Simple Comment Form -->
      <form id="commentForm" action="save_comment.php" method="post">
        <div class="form-group">
          <label for="comment">Your Comment:</label>
          <textarea id="comment" name="comment" rows="4" placeholder="Share your thoughts..." required maxlength="1000"></textarea>
          <small>Maximum 1000 characters</small>
        </div>
        
        <button type="submit" class="btn btn-primary">💬 Send Comment</button>
      </form>

      <!-- Comments Display -->
      <div id="commentsList">
        <p>Loading comments...</p>
      </div>
      
      <!-- Static Comments -->
      <div id="staticComments">
        <h3>Recent Comments</h3>
      <?php
        if ($conn && !$conn->connect_error) {
            // Create table if needed
            $conn->query("CREATE TABLE IF NOT EXISTS comments (
                id INT AUTO_INCREMENT PRIMARY KEY,
                comment TEXT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");
            
            $result = $conn->query("SELECT comment, created_at FROM comments ORDER BY created_at DESC LIMIT 10");

          if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                    $date = htmlspecialchars(date('M j, Y \a\t g:i A', strtotime($row['created_at'])), ENT_QUOTES, 'UTF-8');
                    $comment = htmlspecialchars($row['comment'], ENT_QUOTES, 'UTF-8');
                    echo "<div class='static-comment'><strong>Anonymous</strong> ($date): $comment</div>";
              }
          } else {
                echo "<p>No comments yet. Be the first to share your thoughts!</p>";
          }
      } else {
            echo "<p>Comments temporarily unavailable.</p>";
      }
      ?>
      </div>
    </section>
    
    <div class="footer-info">
    <p><strong>By Infodoc in CEP UR BUSOGO CAMPUS — 27 Ukwakira 2024</strong></p>
    </div>
  </footer>

  <script src="java.js"></script>
</body>
</html>