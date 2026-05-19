<?php
   /**
   * Template Name: Office Location
   */
   ?>  
<?php get_header(); ?>
<style>
    .page-id-125.field-item.even.mt-4.mt-md-0 {
    display: none!important;
}
</style>
   <!-- banner section -->
 <?php 
                $image1 = get_field('inner_banner');?>
                    
        <section class="blogmain-section" style="background-image: url(<?php echo esc_url($image1['url']); ?>)">
            <div class="container">
              <div class="bg-lable">
              <h2 class="blog-heading"><?php single_post_title(); ?></h2>
              <p><a href="<?php echo esc_url(site_url('/'))?>"> Home</a> / <?php single_post_title(); ?></p>
            </div>
            </div>
        </section>
        <!-- end banner section -->
 <!-- about section -->
        <section class="blog-section bg-gray sec-padd">
          <div class="container">
            <div class="row align-items-center">
                 <div class="col-md-6">
                  <?php the_field('register_office_address'); ?>
                  <div class="custom-select mt-4">
                    <label>Branch Office</label>
                   
                  <?php
            
            if (have_rows('office_location')) {
  ?>
    <select id="select-option-address" class="form-select w-auto">
    <option selected>Select</option>
      <?php 
        while (have_rows('office_location')) {
          the_row();
          ?><option value="<?php the_sub_field('location'); ?>"><?php the_sub_field('location'); ?></option><?php 
        }
      ?>
    </select>
  <?php 
}
            ?>
                
                
                  </div>
                  <div class="all_listing_address">
            <?php if( have_rows('office_location') ): ?>
    
    <?php while( have_rows('office_location') ): the_row(); 
        $image = get_sub_field('image');
             $form = get_sub_field('address');
        ?>
       
            <p data-attribute="<?php the_sub_field('location'); ?>" class="mt-4"><?php echo $form; ?></p>
     
    <?php endwhile; ?>
   
<?php endif; ?>
                  </div>
                 </div>
                 <div class="col-md-6">
<div class="field-item even mt-4 mt-md-0">
<p>
     <ul class="marker">
                    <li class="regi-office branch-1"  style="top: 34%; left: 22.5%;"> 
                    <a href="#delhi"  class="location-link"></a>
                     <div class="address">
                    <h6><b>Delhi</b></h6>
                       <p><i class="fa-solid fa-location-dot"></i> Plot No. 25, Okhla Phase- 3, New Delhi – 110020</p>
                       <p><i class="fa-solid fa-envelope"></i> <a href="mailto:rilinfo@minosha.in">rilinfo@minosha.in</a></p>
                       <p><i class="fa-solid fa-phone"></i> 011–42266250</p>
                    </div>
                    </li>
                    <li class="branch-01"  style="top: 34%; left: 23.3%;"> 
                    <a href="#delhi"  class="location-link"></a>
                     <div class="address">
                    <h6><b>Delhi</b></h6>
                       <p><i class="fa-solid fa-location-dot"></i> Plot No. 25, Okhla Phase- 3, New Delhi – 110020</p>
                       <p><i class="fa-solid fa-envelope"></i> <a href="mailto:rilinfo@minosha.in">rilinfo@minosha.in</a></p>
                       <p><i class="fa-solid fa-phone"></i> 011–42266250</p>
                    </div>
                    </li>
                    <li class="regi-office branch-2" style="top:45.8%; left: 46%;">
                          <a href="#westbengal" class="location-link"></a>
                            <div class="address">
                    <h6><b>Kolkata</b></h6>
                       <p><i class="fa-solid fa-location-dot"></i> Salt Lake Electronics Complex, Plot : A1/1&2, Block – GP,
Sector- V, Kolkata – 700 091</p>
                       <p><i class="fa-solid fa-envelope"></i> <a href="mailto:ril.info@minosha.in">ril.info@minosha.in</a></p>
                       <p><i class="fa-solid fa-phone"></i> 1800-103-0066</p>
                    </div>
                      </li>
                          <li class="regi-office branch-3" style="top: 58%; left: 25.5%;">
                               <a href="#telangana" class="location-link"></a>
                                 <div class="address">
                    <h6><b>Hyderabad</b></h6>
                       <p><i class="fa-solid fa-location-dot"></i> #No. 6-3-1192/1/1, Block III, 1st Floor, Office no. 118,
“White House” Kundanbagh, Begumpet, Hyderabad – 500016.</p>
                       <p><i class="fa-solid fa-envelope"></i> <a href="mailto:ril.info@minosha.in">ril.info@minosha.in</a></p>
                       <p><i class="fa-solid fa-phone"></i> 040 – 4476 3444</p>
                    </div>
                      </li> 
                        <li class="regi-office branch-4" style="top: 67%; left: 16.5%;">
                             <a href="#karnataka" class="location-link"></a>
                                    <div class="address">
                    <h6><b>Bangalore</b></h6>
                       <p><i class="fa-solid fa-location-dot"></i> Ground Floor, Prestige Towers, # 99 & 100, Residency Road,
BANGALORE – 560 025</p>
                       <p><i class="fa-solid fa-envelope"></i> <a href="mailto:ril.info@minosha.in">ril.info@minosha.in</a></p>
                       <p><i class="fa-solid fa-phone"></i> 41477620, 41477621</p>
                    </div>
                      </li> 
                         <li class="regi-office branch-5" style="top: 47%; left: 7.5%;">
                              <a href="#gujarat"  class="location-link"></a>
                                   <div class="address">
                    <h6><b>Ahmedabad</b></h6>
                       <p><i class="fa-solid fa-location-dot"></i> Ground Floor, Sakar 4, Ashram Rd, opposite M.J. Library,
Ellisbridge, Ahmedabad – 380006</p>
                       <p><i class="fa-solid fa-envelope"></i> <a href="mailto:ril.info@ricoh.co.in">ril.info@ricoh.co.in</a></p>
                       <p><i class="fa-solid fa-phone"></i> 079 4026 7900</p>
                    </div>
                      </li> 
                       <li class="regi-office branch-6" style="top: 57%; left: 11.5%;">
                            <a href="#maharashtra" class="location-link"></a>
                             <div class="address">
                    <h6><b>Mumbai</b></h6>
                       <p><i class="fa-solid fa-location-dot"></i> 4th Floor, Right Hand Side, Wing A, Indiana House, Makwana Road, Marol Naka, Andheri East, Mumbai – 400059</p>
                       <p><i class="fa-solid fa-envelope"></i> <a href="mailto:ril.info@minosha.in">ril.info@minosha.in</a></p>
                       <p><i class="fa-solid fa-phone"></i> +91 22 66833000 </p>
                    </div>
                      </li> 
                        <li class="regi-office branch-7" style="top: 59%; left: 14%;">
                             <a href="#maharashtra" class="location-link"></a>
                                  <div class="address">
                    <h6><b>Pune</b></h6>
                       <p><i class="fa-solid fa-location-dot"></i> Galaxy Gardens, 2nd Floor, S.No. 479 / 480 A,
Behind Gera Sterling North Main Road
Koregaon Park Pune-411001</p>
                       <p><i class="fa-solid fa-envelope"></i> <a href="mailto:ril.info@minosha.in">ril.info@minosha.in</a></p>
                       <p><i class="fa-solid fa-phone"></i> 020 – 67280900</p>
                    </div>
                      </li> 
                         <li class="regi-office branch-8" style="top: 74.8%; left: 23.58%;">
                              <a href="#tamilnadu" class="location-link"></a>
                                      <div class="address">
                    <h6><b>Chennai</b></h6>
                       <p><i class="fa-solid fa-location-dot"></i> JK Tower, 1st Floor, ‘B’ Wing, No.28, Bazullah Road, T Nagar,
Chennai – 600017.</p>
                       <p><i class="fa-solid fa-envelope"></i> <a href="mailto:ril.info@minosha.in">ril.info@minosha.in</a></p>
                       <p><i class="fa-solid fa-phone"></i> (044) 42044125</p>
                    </div>
                      </li> 
                      <!-- Registered Office -->
                       </li> 
                      <!--   <li class="regi1" style="top: 74.8%; left: 55.58%;">-->
                      <!--        <a href="#A&NIslands" class="location-link"></a>-->
                      <!--</li> -->
                      <!-- <li class="regi2" style="top: 64.8%; left: 24.58%;">-->
                      <!--        <a href="#andhrapradesh" title="Andhra Pradesh" class="location-link"></a>-->
                      <!--</li> -->
                    </ul>
    <img style="width:414px;" src="<?php echo esc_url(site_url('/'))?>wp-content/uploads/2025/05/India-Map.png" alt="India Map" usemap="#location">
  
                      </p>
<p>&nbsp;</p>
  
  

 
<p>
    <map id="location"   name="location" > 
  
<area alt="Jammu & Kashmir" title="Jammu & Kashmir" class="link--a" href="#jammuandkashmir" coords="113,125 121,123 123,115 133,113 139,117 158,122 161,117 157,111 156,103 167,99 172,91 172,82 167,76 155,77 142,81 131,75 118,66 112,59 93,61 83,70 86,76 99,87 92,98 92,116 108,126" shape="poly">
 
<area alt="Himachal Pradesh" title="Himachal Pradesh" href="#himachalpradesh" coords="130,145 127,140 122,135 121,126 124,118 128,115 135,117 145,118 148,123 150,125 156,136 157,139 152,141 143,146 143,153 138,152 134,146" shape="polygon">
 
<area title="Chandigarh" alt="" coords="132,146 145,142 158,136 174,130 201,134 179,138 168,138 156,143 140,147 140,154" shape="poly" href="#chandigarh" />
 
<area alt="Punjab" title="Punjab" href="#punjab" coords="104,158 97,158 100,151 104,145 106,138 109,134 114,129 117,132 124,141 131,146 133,150 129,154 125,155 121,159 113,160 112,158" shape="polygon">
 
<area title="Rajasthan" alt="" coords="58,231 45,212 40,199 40,207 36,202 45,193 50,189 57,192 75,187 79,179 86,171 98,162 91,161 103,166 111,176 115,180 121,193 131,192 136,197 142,205 133,213 126,221 132,228 130,237 123,240 119,233 114,232 112,227 105,231 102,238 103,247 98,256 90,250 86,240 85,234 78,234 69,233" shape="poly" href="#rajasthan" />
 
<area title="Gujarat" alt="" coords="66,282 62,287 52,287 47,290 42,289 39,282 35,276 29,270 33,268 42,265 48,256 41,256 33,258 27,256 21,250 20,245 24,243 32,242 38,242 49,240 53,241 59,236 68,235 73,239 80,239 82,245 85,251 91,257 96,260 93,269 93,277 91,284 87,293 81,297 73,284 75,278 71,268" shape="poly" href="#gujarat" />
 
<area title="Maharashtra" alt="" coords="86,359 93,351 101,346 109,340 136,322 144,311 152,304 172,309 180,314 180,307 180,296 176,284 167,282 159,282 148,284 135,280 128,288 116,286 103,281 96,278 95,288 93,292 89,297 84,302 75,302 75,319 78,336 82,356" shape="poly" href="#maharashtra" />
 
<area title="Goa" alt="" coords="84,366 84,360 90,361 94,364 93,369 93,373 92,373 87,369" shape="poly" href="#goa" />
 
<area title="Madhya Pradesh" alt="" coords="106,279 102,271 95,271 98,264 101,258 104,252 106,241 106,235 112,236 117,237 113,244 116,249 123,245 130,247 134,241 136,235 140,231 140,224 134,224 128,222 135,215 141,211 154,206 158,209 157,217 150,225 148,232 148,241 160,241 157,233 156,227 164,232 175,229 180,233 190,233 195,232 204,238 207,247 205,250 194,250 198,256 201,260 194,267 184,272 181,280 174,280 163,278 155,279 141,280 137,276 123,286" shape="poly" href="#madhyapradesh" />
 
<area title="Karnataka" alt="" coords="95,384 94,374 94,352 103,347 114,342 126,337 135,327 138,330 139,336 136,346 136,353 133,358 132,367 126,375 129,387 137,389 150,393 150,401 141,401 139,410 134,413 124,416 99,399 98,392" shape="poly" href="#karnataka" />
 
<area title="Kerala" alt="" coords="100,401 106,408 114,413 121,418 128,427 129,436 132,439 134,450 134,458 132,462 125,457 119,444 118,434 113,429 110,417 107,413" shape="poly" href="#kerala" />
 
<area title="Tamil Nadu" alt="" coords="127,421 137,417 141,409 150,402 159,399 166,399 176,393 180,397 174,406 172,411 166,414 168,424 169,432 160,437 155,445 151,451 145,458 140,464 136,465 136,451 137,441 135,434 129,435 127,424" shape="poly" href="#tamilnadu" />
 
<area title="Pondicherry" alt="" coords="170,413 168,414 168,424 170,432 181,431 222,426 172,415" shape="poly" href="#pondicherry" />
 
<area title="Andhra Pradesh" alt="" coords="152,397 151,390 143,386 138,385 139,380 133,379 128,374 131,370 133,362 135,358 139,354 145,352 150,351 157,347 173,338 180,337 187,335 210,327 220,319 222,316 231,319 226,325 220,331 220,334 212,337 207,341 205,346 198,354 193,352 181,361 174,365 174,374 174,384 177,391 169,395 161,398" shape="poly" href="#andhrapradesh" />
 
<area title="Haryana" alt="" coords="128,187 123,187 121,184 116,176 112,168 114,163 120,162 126,158 130,156 135,151 139,156 136,161 135,168 134,175 136,182 138,184 139,189 137,192 133,185" shape="poly" href="#haryana" />
 
<area title="Delhi" alt="" coords="136,176 145,174 152,176 159,178 155,182 150,187 141,187 135,181" shape="poly" href="#delhi" />
 
<area title="Uttarakhand" alt="" coords="142,157 145,150 149,145 157,144 161,144 166,147 172,150 178,156 182,158 179,165 176,171 173,178 170,179 165,177 161,174 158,168 155,167 151,162 149,165 145,165" shape="poly" href="#uttarakhand" />
 
<area  title="Uttar Pradesh" alt="" coords="139,192 150,188 162,180 168,181 178,182 185,186 194,192 203,195 212,198 217,201 222,202 224,206 222,211 226,216 225,218 219,223 216,228 216,242 213,246 210,247 210,236 206,236 199,231 185,229 176,226 170,228 164,228 159,225 159,221 161,215 161,206 155,204 148,204 143,202" shape="poly" href="#uttarpradesh" />
 
<area title="Bihar" alt="" coords="221,236 218,230 220,225 225,222 231,222 233,220 228,215 226,212 226,207 226,203 223,196 232,204 239,205 248,209 266,210 269,212 270,217 270,226 265,231 264,236 257,239 250,234 245,237 238,238 230,238" shape="poly" href="#bihar" />
 
<area title="Chattisgarh" alt="" coords="190,331 186,327 180,322 179,315 187,311 184,307 183,302 183,297 182,289 182,284 184,279 187,273 194,268 203,264 204,260 203,255 200,253 211,251 215,246 219,249 221,255 223,259 225,262 223,269 219,277 216,283 209,284 204,291 204,300 204,301 199,301 200,307 201,312 201,316 200,321 196,325" shape="poly" href="#chattisgarh" />
 
<area title="Orissa" alt="" coords="193,330 202,321 204,315 203,304 211,305 208,298 211,288 220,280 225,273 231,270 237,272 250,275 261,272 270,276 258,284 261,291 258,300 247,304 243,304 239,310 232,315 222,314 216,322 208,323" shape="poly" href="#orissa" />
 
<area title="Jharkhand" alt="" coords="223,249 218,247 217,242 223,240 229,241 236,242 243,240 250,236 256,243 262,238 267,232 269,232 267,240 259,244 255,247 247,252 250,257 254,260 258,265 258,270 253,267 250,272 244,272 240,267 234,267 228,267 226,256 224,250" shape="poly" href="#jharkhand" />
 
<area title="Sikkim" alt="" coords="270,201 276,203 284,202 281,196 279,191 279,185 272,185 269,187 269,198" shape="poly" href="#sikkim" />
 
<area title="West Bengal" alt="" coords="259,263 257,260 253,256 250,253 264,245 268,242 270,237 276,222 275,240 279,246 281,253 283,262 284,270 281,275 279,275 275,271 273,276 268,272 264,269 260,264" shape="poly" href="#westbengal" />
 
<area title="Tripura" alt="" coords="313,252 312,247 311,242 314,238 318,237 321,235 323,236 324,244 321,254 318,254" shape="poly" href="#tripura" />
 
<area title="Mizoram" alt="" coords="335,269 332,269 329,264 327,254 326,245 326,239 329,234 333,236 338,239 339,253 335,254 336,262 336,266" shape="poly" href="#mizoram" />
 
<area title="Manipur" alt="" coords="337,220 347,216 351,214 351,220 352,225 349,232 348,236 344,239 340,238 337,236 335,234 335,225" shape="poly" href="#manipur" />
 
<area title="Assam" alt="" coords="325,233 325,224 323,210 313,207 300,210 289,212 294,203 320,199 328,198 337,193 349,184 357,181 359,184 351,193 342,197 340,206 336,212 332,217 331,229 333,224" shape="poly" href="#assam" />
 
<area title="Arunachal Pradesh" alt="" coords="343,162 349,163 360,159 365,159 367,168 369,172 375,185 379,176 376,173 374,188 365,190 363,195 357,198 362,187 363,181 363,176 351,178 347,181 342,185 337,190 331,194 320,194 318,193 314,188 319,185 326,181 330,176 335,172 342,167" shape="poly" href="#arunachalprades" />
 
<area title="Nagaland" alt="" coords="341,215 338,219 340,210 343,204 347,198 353,193 355,200 355,207 357,213 353,216 350,215 344,215" shape="poly" href="#nagaland" />
 
<area title="Meghalaya" alt="" coords="296,224 292,222 297,214 301,214 310,213 315,212 321,213 323,223 323,226 313,224 298,224" shape="poly" href="#meghalaya" />
 
<!--<area title="Lakshadweep Islands" alt="" coords="37,405,32,435,20,439,18,457,94,455,94,440,72,438,65,411,52,403" shape="poly" href="#lakshadweep-islands" />-->
 
<area title="A&amp;N Islands" alt="" coords="351,361 346,369 344,379 340,388 340,400 338,411 338,421 332,426 326,429 313,430 300,430 321,437 335,438 355,436 380,436 380,433 359,430 339,430 347,439 351,444 356,451 358,457 366,466 367,473 357,467 352,459 347,452 343,445 341,438" shape="poly" href="#A&NIslands" />

 </map>

 
 </p>
<p>&nbsp;</p>
</div>
</div>
            </div>
          </div>
            </div> 
        </section>
        <section class="sec-padd" style="
    display: none;
">
          <div class="container">
         
                   <div id="A&NIslands">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">A &amp; N Islands</h2>
                <div class="row gy-4">
           
                                                            
                                            <!--<div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Vaishnovi Traders</h5>
<div class="card-body">
<p><strong>Address : </strong>Ground Floor,Plot No.8 By 13, Near Banaras Store, Delanipur,Port Blair,South Andaman,Andamans &amp; Nicobar Islands-744102</p><p><strong>Telephone : </strong>  <a href="tel:9679578136">9679578136</a>  , <a href="tel:9732471006">9732471006</a></p><p><strong>E-Mail : </strong><a href="mailto:vaishnovipbtraders@gmail.com">vaishnovipbtraders@gmail.com</a></p><p></p></div>
                </div>
                       </div>-->
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>T.T. Trading Company</h5>
<div class="card-body">
<p><strong>Address : </strong>First Floor, Phoenix Lodge Building, 64 M A Road, Phoenix Bay, Port Blair</p><p><strong>Telephone : </strong>  <a href="tel:03192-241169">03192-241169</a>  , <a href="tel:9932087208">9932087208</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>
                                     <div id="andhrapradesh">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Andhra Pradesh</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Arcot Automations</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://www.google.com/maps/place/Gestetner+Ricoh+Arcot+Automation/@13.6318393,79.4215812,15z/data=!4m6!3m5!1s0x3a4d4b0644bec69d:0x1d568a720693a284!8m2!3d13.6318393!4d79.4215812!16s%2Fg%2F11dzt4v64g" target="_blank">Head Post Offie Road, Opp BSNL Office, Tirupati 517501</a></p><p><strong>Telephone : </strong>  <a href="tel:9849326009">9849326009</a>  , <a href="tel:08772223209">08772223209</a> , <a href="tel:9640911121/25">9640911121</a>, <a href="tel:9640911121/25">9640911125</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Magnus Sales Corporation</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://www.google.com/search?q=Magnus+Sales+Corporation%2C+HB+Colony+Road%2C+Bhanu+Nagar%2C+Isukathota%2C+Maddilapalem%2C+Visakhapatnam%2C+Andhra+Pradesh&rlz=1C1UEAD_enIN974IN974&tbm=lcl&sxsrf=AJOqlzULyXFcwT8ol69bb6l6IfQ9zHFvGw%3A1678797123788&ei=Q2kQZLzjL5eLseMPhIiqOA&oq=magnus+sales+&gs_lcp=Cg1nd3Mtd2l6LWxvY2FsEAEYBzIFCAAQgAQyBggAEBYQHjIGCAAQFhAeMgYIABAWEB4yBggAEBYQHjIGCAAQFhAeMggIABAWEB4QDzICCCYyBQgAEIYDMgUIABCGAzoECCMQJzoHCCMQ6gIQJzoFCAAQkQI6CwgAEIAEELEDEIMBOggIABCxAxCDAToECAAQAzoECAAQQzoKCAAQsQMQgwEQQzoHCAAQsQMQQzoKCAAQgAQQFBCHAjoICAAQgAQQsQM6BwgAEIAEEApQiQZYw1Jg0bABaAFwAHgEgAGbAogBwyKSAQQyLTE5mAEAoAEBsAEKwAEB&sclient=gws-wiz-local#rlfi=hd:;si:;mv:[[17.742950177319027,83.3232614656078],[17.742590222680974,83.32288353439219]]" target="_blank">#DNo. 54-11-3/7, SR Elegance Go’s Colony, Near DR V.S.Krishna College, I Suka Thota Visakhapatnam 5300013</a></p><p><strong>Telephone : </strong>  <a href="tel:9848425053">9848425053</a> </p><p><strong>E-Mail : </strong><a href="mailto:mangussalescorp@gmail.com">mangussalescorp@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Sri Panduranga Automations</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://www.google.com/search?rlz=1C1UEAD_enIN974IN974&tbs=lf:1,lf_ui:2&tbm=lcl&sxsrf=AJOqlzU98WLE4DDZDb_rijQYYoytVeFckA:1678796874037&q=sri+panduranga+automations&rflfq=1&num=10&rldimm=14357177484625546970&ved=2ahUKEwi5xs7atdv9AhWh4HMBHXplCzAQu9QIegQIDxAK#rlfi=hd:;si:;mv:[[16.5187937,80.6419203],[16.512988,80.62819309999999]]" target="_blank">Panduranga Mahal Swamy Street, Gandhinagar, Vijayawada 520003</a></p><p><strong>Telephone : </strong>  <a href="tel:0866-6572233">0866-6572233</a>  , <a href="tel:9848244986">9848244986</a></p><p><strong>E-Mail : </strong><a href="mailto:panduranga.vja@gmail.com">panduranga.vja@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Sri Nidhi Office Automation</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://www.google.com/maps/place/Srinidhi+office+automation+sales+%26+sarvice+(Ricoh)/@15.8351217,78.0269488,15z/data=!4m6!3m5!1s0x3bb5e7ffcb4fdaed:0x312245a96f08094b!8m2!3d15.8351217!4d78.0269488!16s%2Fg%2F11td44hqqw" target="_blank">Plot No.6, H.No.46/1-M-20-B2-1, Chanakyapuri Colony, Budhavarapet Kurnool 518003</a></p><p><strong>Telephone : </strong>  <a href="tel:08518-311397">08518-311397</a>  , <a href="tel:08518-">08518-255668</a> , <a href="tel:9703357959">9703357959</a></p><p><strong>E-Mail : </strong><a href="mailto:srinidhioa@yahoo.in">srinidhioa@yahoo.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5> Ram’s Image Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://www.google.com/search?q=ram%27s+image+solutions+rajahmundry&rlz=1C1UEAD_enIN974IN974&tbm=lcl&sxsrf=AJOqlzWW2GoV1pj9OApEjxF9p0yTxMFWTA%3A1678796884693&ei=VGgQZML5KdeXseMP58W2iAw&oq=Ram%27s+image+solutions+r&gs_lcp=Cg1nd3Mtd2l6LWxvY2FsEAEYATIHCCEQoAEQCjIHCCEQoAEQCjIECCEQFTIICCEQFhAeEB0yCAghEBYQHhAdMgoIIRAWEB4QDxAdMgoIIRAWEB4QDxAdMggIIRAWEB4QHTIICCEQFhAeEB0yCAghEBYQHhAdOgQIIxAnOgcIIxDqAhAnOgUIABCRAjoICAAQsQMQgwE6CwgAEIAEELEDEIMBOgUIABCABDoECAAQQzoHCAAQsQMQQzoICAAQgAQQsQM6BwgAEIAEEAo6BQgAEIYDOgYIABAWEB46CAgAEBYQHhAKOgYIABAeEA06CggAEBYQHhAPEAo6CggAEB4QDRAPEAo6CggAEA0QgAQQsQM6DQgAEA0QgAQQsQMQgwE6BwgAEA0QgAQ6BQghEKABULsGWPaMAWD7qAFoAXAAeASAAaoCiAHIOJIBBDItMjmYAQCgAQGwAQrAAQE&sclient=gws-wiz-local#rlfi=hd:;si:4293030147140021973;mv:[[16.99815947731903,81.80075469876994],[16.997799522680975,81.80037830123007]]" target="_blank">#85-10-21, Sri Krishna Residency, Srinagar Colony, Rajahmundry – 533107</a></p><p><strong>Telephone : </strong>  <a href="tel:0883- 2431636">0883- 2431636</a>  , <a href="tel:7842343568">7842343568</a> , <a href="tel:9440191636">9440191636</a></p><p><strong>E-Mail : </strong><a href="mailto:rams_image_soutions@yahoo.co.in">rams_image_soutions@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Surya Agencies</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://www.google.com/maps/place/Surya+Agencies/@14.4456792,79.9797881,15z/data=!4m6!3m5!1s0x3a4c8cccbbf8b503:0x8be3f4cb1b3b0243!8m2!3d14.4456792!4d79.9797881!16s%2Fg%2F11g9nlqlbs" target="_blank">24/ 446 Svs Complex, Room No. 1, Near Nehru Statue, Nellore 524003</a></p><p><strong>Telephone : </strong>  <a href="tel:0861-2329183">0861-2329183</a>  , <a href="tel:0861-5584054">0861-5584054</a> , <a href="tel:9849219180">9849219180</a></p><p><strong>E-Mail : </strong><a href="mailto:surya_agencies2222@yahoo.com">surya_agencies2222@yahoo.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>The Advanced Comm. Systems &amp; Service</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://www.google.com/maps/place/The+Advanced+Communication+Systems+%26+Services/@16.5137899,80.6292157,15z/data=!4m6!3m5!1s0x3a35fab1403de667:0xbd44fe9b83e66a7b!8m2!3d16.5137899!4d80.6292157!16s%2Fg%2F1tf78j67" target="_blank">Door No.27-21-22/4, Kaleswararao Road, Governorpet, Vijayawada – 520002</a></p><p><strong>Telephone : </strong>  <a href="tel:9848124222">9848124222</a> </p><p><strong>E-Mail : </strong><a href="mailto:durgaprasad@theacss.com">durgaprasad@theacss.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Smartek Print Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://www.google.com/search?rlz=1C1UEAD_enIN974IN974&tbs=lf:1,lf_ui:2&tbm=lcl&sxsrf=AJOqlzVjXn9ohOtJwtllwbHueAfJCs2zng:1678797109792&q=smartek+print+solutions+visakhapatnam&rflfq=1&num=10&rldimm=14373970395856387938&ved=2ahUKEwi46YPLttv9AhXBErcAHb5pAzAQu9QIegQIDhAK#rlfi=hd:;si:14373970395856387938;mv:[[17.733375199999998,83.30803329999999],[17.7249455,83.306316]];tbs:lrf:!1m4!1u2!2m2!2m1!1e1!2m1!1e2!3sIAE,lf:1,lf_ui:2" target="_blank"># 50-87-10, Madhura Nagar, Nr.Seetampeta Vinayaka Temple, Visakhapatnam-530016</a></p><p><strong>Telephone : </strong>  <a href="tel:9110757433">9110757433</a>  , <a href="tel:9502704618">9502704618</a></p><p><strong>E-Mail : </strong><a href="mailto:smartekprintsolutions@gmail.com">smartekprintsolutions@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>
                                     <div id="arunachalprades">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Arunachal Pradesh</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Swastik Systems</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://maps.app.goo.gl/JicuFN4gpbFD393cA" target="_blank">Near Old MLA hostel Barapani, Naharlagun, Arunachal Pradesh 791110</a></p><p><strong>Telephone : </strong>  <a href="tel:0360-2243275">0360-2243275</a>  , <a href="tel:0360-2248297">0360-2248297</a> , <a href="tel:9436041310">9436041310</a></p><p><strong>E-Mail : </strong><a href="mailto:jainsaroj2003@rediffmail.com">jainsaroj2003@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>
                                     <div id="assam">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Assam</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Gogoi Enterprise</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://maps.app.goo.gl/3ny5vwGqQ2cyFNC48" target="_blank">A-1, Khalil Market, Thana Charali Dibrugarh 786001</a></p><p><strong>Telephone : </strong>  <a href="tel:0373-2322883">0373-2322883</a>  , <a href="tel:9435476429">9435476429</a> , <a href="tel:9435131471">9435131471</a></p><p><strong>E-Mail : </strong><a href="mailto:projitsharma@yahoo.co.in">projitsharma@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Techweb Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://maps.app.goo.gl/cvRCKCQ6MrLGoGCa7" target="_blank"></a>Saswata Building, 2nd Floor, Dr. B.Baruah Road, Ulubari, Guwahati – 781007</p><p><strong>Telephone : </strong>  <a href="tel:9774025154">9774025154</a> </p><p><strong>E-Mail : </strong><a href="mailto:sales.techwebsolutions@gmail.com">sales.techwebsolutions@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Safe Choice</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://maps.apple.com/place?ll=24.813070,92.796419&q=SOMNATH%20DASGUPTA%E2%80%99s%20Location&t=m" target="_blank">Joy Prakash Sarani, Rangirkhari, Silchar, Assam – 788005</a></p><p><strong>Telephone : </strong>  <a href="tel:9707570778">9707570778</a>  , <a href="tel:7002692584">7002692584</a></p><p><strong>E-Mail : </strong><a href="mailto:safechoicesilchar@gmail.com">safechoicesilchar@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Nimbus</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://maps.app.goo.gl/GzKFGXPSw4K1Mfee7" target="_blank">G.N.B. Road Nagaon 782001</a></p><p><strong>Telephone : </strong>  <a href="tel:9864309919">9864309919</a>  , <a href="tel:9435062618">9435062618</a> , <a href="tel:9401306282">9401306282</a></p><p><strong>E-Mail : </strong><a href="mailto:nimbus11ricoh@gmail.com">nimbus11ricoh@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Swastik Systems</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://maps.app.goo.gl/Yy4L1vgdRXQ5fGer5" target="_blank">c/o Satyanarayan Complex, Opp. Bora Service, G.S.Road, Guwahati 781007</a></p><p><strong>Telephone : </strong>  <a href="tel:9401673028">9401673028</a>  , <a href="tel:8133051310">8133051310</a></p><p><strong>E-Mail : </strong><a href="mailto:swastiksystemsghy@gmail.com">swastiksystemsghy@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>
                                     <div id="bihar">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Bihar</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Ashirwad Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://maps.google.com/?cid=10469487201935261054" target="_blank">Road No. 6, White House Compound, Gaya 823001</a></p><p><strong>Telephone : </strong>  <a href="tel:9431085712">9431085712</a>  , <a href="tel:9334979233">9334979233</a></p><p><strong>E-Mail : </strong><a href="mailto:narain.vikas@rediffmail.com">narain.vikas@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Digital Solution</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://maps.google.com/?cid=7073037027002734704" target="_blank">Ayodhya Apartment Sinha Library Road Patna 800001</a></p><p><strong>Telephone : </strong>  <a href="tel:9708035279">9708035279</a> </p><p><strong>E-Mail : </strong><a href="mailto:digital.solution@rediffmail.com">digital.solution@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Krishna Consultancy Services</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://maps.google.com/?cid=16013477065056859703" target="_blank">Boring Road, Patna 800001</a></p><p><strong>Telephone : </strong>  <a href="tel:0612-3292069">0612-3292069</a> </p><p><strong>E-Mail : </strong><a href="mailto:kaplng@satyam.net.in">kaplng@satyam.net.in</a> , <a href="mailto:kcspat@rediffmail.com">kcspat@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                           <!-- <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Alliance Infotech</h5>
<div class="card-body">
<p><strong>Address : </strong>Aorajita, Besides Axis Bank , Opp A.N.College, Boring Road, Patna – 13</p><p><strong>Telephone : </strong>  <a href="tel:0612 -25760634">0612 -25760634</a>  , <a href="tel:07033090637">07033090637</a></p><p><strong>E-Mail : </strong><a href="mailto:Info_alliance@engineer.com">Info_alliance@engineer.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Computer India</h5>
<div class="card-body">
<p><strong>Address : </strong>C.S Compound, M.G Road, Bhagalpur, Bhagalpur – 812001</p><p><strong>Telephone : </strong>  <a href="tel:0641-2420270">0641-2420270</a>  , <a href="tel:09334276225">09334276225</a></p><p><strong>E-Mail : </strong><a href="mailto:computerindia.bgp@gmail.com">computerindia.bgp@gmail.com</a></p><p></p></div>
                </div>
                       </div>-->
                                                                
                                                   
              </div>
            </div>
      </div>
                                     <div id="chandigarh">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Chandigarh</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Paramatrix Info Solution Pvt Ltd.</h5>
<div class="card-body">
<p><strong>Address : </strong><a href= "https://goo.gl/maps/zFAgB1Ur2oywFprz9" target="_blank">SCO No.112-113, Sector-34A, Chandigarh 160034</a></p><p><strong>Telephone : </strong>  <a href="tel:9872066190">9872066190</a>  , <a href="tel:0172-4644333">0172-4644333</a> , <a href="tel:0172-3918397">0172-3918397</a>,  <a href="tel:0172-2603030">0172-2603030</a></p><p><strong>E-Mail : </strong><a href="mailto:sales@paramatrixinfo.com">sales@paramatrixinfo.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Image Communication Systems</h5>
<div class="card-body">
<p><strong>Address : </strong>Showroom No-7-8 MG Regency Complex. NH-21A, Baddi 173205</p><p><strong>Telephone : </strong>  <a href="tel:098160-20858">098160-20858</a>  , <a href="tel:9318920858">9318920858</a> , <a href="tel:01795-320404">01795-320404</a></p><p><strong>E-Mail : </strong><a href="mailto:image_sks@rediffmail.com">image_sks@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Image Communication Systems</h5>
<div class="card-body">
<p><strong>Address : </strong>Showroom No-274 First Floor, Sector -32D Chandigarh 160031</p><p><strong>Telephone : </strong>  <a href="tel:0172-4044698">0172-4044698</a>  , <a href="tel:9318920858">9318920858</a> , <a href="tel:9915733001">9915733001</a></p><p><strong>E-Mail : </strong><a href="mailto:imagechd@yahoo.com">imagechd@yahoo.com</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>
                                     <div id="delhi">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Delhi</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Branch Office Delhi</h5>
<div class="card-body">
<p><strong>Address : </strong>Plot No. 25, Okhla Phase- 3, New Delhi – 110020</p><p><strong>Telephone : </strong>  <a href="tel:011 – 42266250">011 – 42266250</a> </p><p><strong>E-Mail : </strong><a href="mailto:ril.info@minosha.in">ril.info@minosha.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Divas Technology</h5>
<div class="card-body">
<p><strong>Address : </strong>3080, Charkhe Walan Chawri Bazar New Delhi 110006</p><p><strong>Telephone : </strong>  <a href="tel:011-23946482">011-23946482</a>  , <a href="tel:9811938776">9811938776</a> , <a href="tel:23959653">23959653</a></p><p><strong>E-Mail : </strong><a href="mailto:divastechnology@yahoo.co.in">divastechnology@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Sign Infosis</h5>
<div class="card-body">
<p><strong>Address : </strong>I – 1, Basement, Lajpat Nagar – 1, New Delhi 110024</p><p><strong>Telephone : </strong>  <a href="tel:011-41015989">011-41015989</a>  , <a href="tel:9810919175">9810919175</a></p><p><strong>E-Mail : </strong><a href="mailto:signinfosis@gmail.com">signinfosis@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Microbase Equipments Private Limited</h5>
<div class="card-body">
<p><strong>Address : </strong>14, National Park, Lajpat Nagar IV, New Delhi 110024</p><p><strong>Telephone : </strong>  <a href="tel:011-26235070">011-26235070</a>  , <a href="tel:9811153414">9811153414</a></p><p><strong>E-Mail : </strong><a href="mailto:microbaseindia@gmail.com">microbaseindia@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Srishti Systems</h5>
<div class="card-body">
<p><strong>Address : </strong>D-5,Krishna Nagar, New Delhi 110051</p><p><strong>Telephone : </strong>  <a href="tel:011-64659100">011-64659100</a>  , <a href="tel:9212137986">9212137986</a> , <a href="tel:9810137986">9810137986</a></p><p><strong>E-Mail : </strong><a href="mailto:support@srishtisystems.net">support@srishtisystems.net</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Sugandha Infonet</h5>
<div class="card-body">
<p><strong>Address : </strong>1186-1187, Sector-19,Pkt-III, Dwarka, New Delhi 110075</p><p><strong>Telephone : </strong>  <a href="tel:55433995">55433995</a>  , <a href="tel:9313293966">9313293966</a></p><p><strong>E-Mail : </strong><a href="mailto:sugandhainfonet@rediffmail.com">sugandhainfonet@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Newgen Digital Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong>F-1/72, Lajpat Nagar , Part-I, New Delhi-110024</p><p><strong>Telephone : </strong>  <a href="tel:9810607835">9810607835</a> </p><p><strong>E-Mail : </strong><a href="mailto:newgendigital@yahoo.com">newgendigital@yahoo.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Delta Business Systems</h5>
<div class="card-body">
<p><strong>Address : </strong>16/82 , Abhinash Mension, Joshi Road No. 3, Karol Bagh, New Delhi-110005</p><p><strong>Telephone : </strong>  <a href="tel:9873180052">9873180052</a>  , <a href="tel:8076716336">8076716336</a></p><p><strong>E-Mail : </strong><a href="mailto:mmanusharma@hotmail.com">mmanusharma@hotmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Ammex Office Solution Pvt Ltd</h5>
<div class="card-body">
<p><strong>Address : </strong>29, 1st floor, sarai jullaina, near NFC community center, Mathura Road, New Delhi-110025</p><p><strong>Telephone : </strong>  <a href="tel:011-26931589">011-26931589</a>  , <a href="tel:8076067432">8076067432</a> , <a href="tel:9810914161">9810914161</a></p><p><strong>E-Mail : </strong><a href="mailto:gulzar@ammexos.com">gulzar@ammexos.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>AMS Infotech</h5>
<div class="card-body">
<p><strong>Address : </strong>116A, 1st Floor, Main Vikas Marg, Shakarpur, Delhi-110092</p><p><strong>Telephone : </strong>  <a href="tel:011-42728497">011-42728497</a>  , <a href="tel:9891157254">9891157254</a> , <a href="tel:9911147034">9911147034</a></p><p><strong>E-Mail : </strong><a href="mailto:anand@amsinfotech.org">anand@amsinfotech.org</a> , <a href="mailto:infoams2@gmail.com">infoams2@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>MKSK Office Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong>120, 1st Floor, Devika Tower 6, Nehru Place, New Delhi 110019</p><p><strong>Telephone : </strong>  <a href="tel:9818858030">9818858030</a> </p><p><strong>E-Mail : </strong><a href="mailto:geetika@mksk.in">geetika@mksk.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Bhupati Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong>Flat No.12 , Block No.2 Shankar Market, Near Super Bazar Compound , Connaught Place, New Delhi-110001</p><p><strong>Telephone : </strong>  <a href="tel:8800389760">8800389760</a> </p><p><strong>E-Mail : </strong><a href="mailto:bhupatienterprises@yahoo.in">bhupatienterprises@yahoo.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>eForce Tech Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong>216, Defence Colony, Flyover Market, (Jangpura extension), New Delhi-110024</p><p><strong>Telephone : </strong>  <a href="tel:011-49145457">011-49145457</a>  , <a href="tel:9971157005">9971157005</a></p><p><strong>E-Mail : </strong><a href="mailto:eforce.services@gmail.com">eforce.services@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>MS Star Computers Pvt Ltd</h5>
<div class="card-body">
<p><strong>Address : </strong>K-1/71, Gali No-36D, Rajapuri, Uttam Nagar, New Delhi-110059</p><p><strong>Telephone : </strong>  <a href="tel:8368727989">8368727989</a>  , <a href="tel:9629021190">9629021190</a></p><p><strong>E-Mail : </strong><a href="mailto:sales@msstarcomputers.com">sales@msstarcomputers.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Sarita Automation Services</h5>
<div class="card-body">
<p><strong>Address : </strong>B 11/4, A West Vinod Nagar, Street No.2, East Delhi – 110092</p><p><strong>Telephone : </strong>  <a href="tel:9810258380">9810258380</a>  , <a href="tel:011-24523572">011-24523572</a></p><p><strong>E-Mail : </strong><a href="mailto:saritaautomation_services@yahoo.co.in">saritaautomation_services@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>A Square Technology</h5>
<div class="card-body">
<p><strong>Address : </strong>WZ – 1626A, NANGAL RAYA, South West Delhi Delhi – 110046</p><p><strong>Telephone : </strong>  <a href="tel:9871331135">9871331135</a> </p><p><strong>E-Mail : </strong><a href="mailto:brnkpsbanm@yahoo.com">brnkpsbanm@yahoo.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Hi Tech Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong>C-40-41-42/II, First Floor, Dwarka Sadan, Connaught Place, New Delhi – 110001</p><p><strong>Telephone : </strong>  <a href="tel:9758311777">9758311777</a>  , <a href="tel:9599634177">9599634177</a></p><p><strong>E-Mail : </strong><a href="mailto:chandelmaharajsingh@yahoo.com">chandelmaharajsingh@yahoo.com</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>
                                     <div id="goa">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Goa</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Global Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong>CHINU, CB-1, Alto Porvorim B B Borkar Road, Bardez Goa – 403 521</p><p><strong>Telephone : </strong>  <a href="tel:0832-2414102-3">0832-2414102-3</a>  , <a href="tel:9822829777">9822829777</a> , <a href="tel:9823137028">9823137028</a></p><p><strong>E-Mail : </strong><a href="mailto:globalegoa@gmail.com">globalegoa@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>VND Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong>SF-12, 2nd Floor, Goa Housing Board Commercial Complex, Journalist Colony Road, Behind BOM, Alto Porvorim, Goa – 403 521</p><p><strong>Telephone : </strong>  <a href="tel:0832-6451321">0832-6451321</a>  , <a href="tel:9822383683">9822383683</a></p><p><strong>E-Mail : </strong><a href="mailto:dk.naik@rocketmail.com">dk.naik@rocketmail.com</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>
                                     <div id="gujarat">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Gujarat</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Branch Office Ahmedabad</h5>
<div class="card-body">
<p><strong>Address : </strong>Ground Floor, Sakar 4, Ashram Rd, opposite M.J. Library, Ellisbridge, Ahmedabad – 380006</p><p><strong>Telephone : </strong>  <a href="tel:079 4026 7900">079 4026 7900</a> </p><p><strong>E-Mail : </strong><a href="mailto:ril.info@ricoh.co.in">ril.info@ricoh.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Anand Office Automation</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://www.google.com/maps/place/Anand+Office+Automation/@21.5172491,70.4593287,17z/data=!3m1!4b1!4m6!3m5!1s0x3958019155555555:0xb27d551aa7529bad!8m2!3d21.5172441!4d70.4615174!16s%2Fg%2F11sb0mglv6" target="_blank">Majumdar Estate (Cellar), Opp. Taluka School Vanzari Chowk, M.G. Road, Junagadh 362001</a></p><p><strong>Telephone : </strong>  <a href="tel:0285 – 2620963">0285 – 2620963</a>  , <a href="tel:9825469521">9825469521</a></p><p><strong>E-Mail : </strong><a href="mailto:anandpaper_jnd@yahoo.com">anandpaper_jnd@yahoo.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Fortune Sales Agency</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://www.google.com/maps/place/Fortune+Sales+Agency/@23.071922,70.1493456,762m/data=!3m1!1e3!4m14!1m7!3m6!1s0x3950ba2400000001:0xeb5355e8f6e7ea46!2sFortune+Sales+Agency!8m2!3d23.071922!4d70.1515343!16s%2Fg%2F11fylkbm6m!3m5!1s0x3950ba2400000001:0xeb5355e8f6e7ea46!8m2!3d23.071922!4d70.1515343!16s%2Fg%2F11fylkbm6m!5m1!1e1" target="_blank">Plot no. 193, Shop No. 1,2,3, Ground Floor, Next to Shiva Motors, Sector 1 A, Gandhidham, Kachchh</a></p><p><strong>Telephone : </strong>  <a href="tel:02836-224617">02836-224617</a>  , <a href="tel:9227626141">9227626141</a> , <a href="tel:9824230842">9824230842</a></p><p><strong>E-Mail : </strong><a href="mailto:businessgim@rediffmail.com">businessgim@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Lynx Communication Systems Private Limited</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://maps.app.goo.gl/smHYY2urGkY9TCsZ6" target="_blank">202 B, Silver point, Behind Express Hotel, R.C Dutt Road, Alkapuri, Vadodara 390007</a></p><p><strong>Telephone : </strong>  <a href="tel:0265 – 2323209">0265 – 2323209</a>  , <a href="tel:9898065044">9898065044</a></p><p><strong>E-Mail : </strong><a href="mailto:mtrivedi@lcspl.com">mtrivedi@lcspl.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Lynx Office Solutions Private Limited</h5>
<div class="card-body">
<p><strong>Address : </strong>1, River View Bunglow, Kandoi Boghlal Mulchand Sweets, B/H Sales India, Off Ashram Road Ahmedabad – 380009</p><p><strong>Telephone : </strong>  <a href="tel:079-40323209">079-40323209</a>  , <a href="tel:9898065044">9898065044</a></p><p><strong>E-Mail : </strong><a href="mailto:ahm@lcspl.com">ahm@lcspl.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Nishi Techno System</h5>
<div class="card-body">
<p><strong>Address : </strong>F-8, Silver Oak, Opp. Swayamber Party Plot, Town Hall, Vidhyanagar Road, Anand 388001</p><p><strong>Telephone : </strong>  <a href="tel:02692 – 245353">02692 – 245353</a>  , <a href="tel:245354">245354</a> , <a href="tel:9825097174">9825097174</a></p><p><strong>E-Mail : </strong><a href="mailto:ricohnishi@gmail.com">ricohnishi@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Pulse Marketing</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://maps.app.goo.gl/keoVBA1nSUZy65L96" target="_blank">M-13 / 14, Skylon Building, GIDC Char Rasta, Vapi</a></p><p><strong>Telephone : </strong>  <a href="tel:0260–2432907">0260–2432907</a>  , <a href="tel:0260–6544035">0260–6544035</a> , <a href="tel:9824179934">9824179934</a></p><p><strong>E-Mail : </strong><a href="mailto:info@pulsevapi.com">info@pulsevapi.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Pulse Technologies</h5>
<div class="card-body">
<p><strong>Address : </strong>S-23 &amp; 24, Lower Ground, Kanaknidhi Complex, Opp. Ghandi Smruti Bhavan, Surat</p><p><strong>Telephone : </strong>  <a href="tel:0261–2462750">0261–2462750</a>  , <a href="tel:0261–2475695">0261–2475695</a> , <a href="tel:9825265032">9825265032</a></p><p><strong>E-Mail : </strong><a href="mailto:pradeepsoni_tech@yahoo.co.in">pradeepsoni_tech@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Shree Office Solutions Private Limited</h5>
<div class="card-body">
<p><strong>Address : </strong>202 &amp; 223, Cosmo Complex, Mahila College Road Rajkot, Gujarat -360001</p><p><strong>Telephone : </strong>  <a href="tel:0281-2444968">0281-2444968</a>  , <a href="tel:9898084466">9898084466</a></p><p><strong>E-Mail : </strong><a href="mailto:rajranipa.sospl@gmail.com">rajranipa.sospl@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Skilltech Office Automation</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://www.google.com/maps/place/Skilltech+office+automation/@23.0436538,72.5828108,17z/data=!3m1!4b1!4m6!3m5!1s0x395e85cebde39481:0x3302200b2459540c!8m2!3d23.0436489!4d72.5849995!16s%2Fg%2F11r5sh191_" target="_blank">F-4, First Floor, Parekh Point Near Radhanpur Circle Mehsana</a></p><p><strong>Telephone : </strong>  <a href="tel:9825374497">9825374497</a>  , <a href="tel:9825086776">9825086776</a></p><p><strong>E-Mail : </strong><a href="mailto:skilltechgnr@yahoo.com">skilltechgnr@yahoo.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Skilltech Office Automation</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://www.google.com/maps/place/Skilltech+Office+Automation/@23.215073,72.6464723,17z/data=!3m1!4b1!4m6!3m5!1s0x395c2bb18f3ec829:0x2356e8acd429a976!8m2!3d23.215073!4d72.648661!16s%2Fg%2F1tfx395x" target="_blank">603, 6th Floor, President Complex, B/h Vijay Petrol Pump, Sector-11, Gandhinagar – 382011</a></p><p><strong>Telephone : </strong>  <a href="tel:079-23243071">079-23243071</a> </p><p><strong>E-Mail : </strong><a href="mailto:skilltechgnr@yahoo.com">skilltechgnr@yahoo.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>IRIS Spectra P. Ltd</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://maps.app.goo.gl/zYFUwmWJQ81QT55a9" target="_blank">401, 4th Floor Abhijeet III, Above Pantaloon, Nr. Law Garden, Ellisbridge, Ahmedabad-380006</a></p><p><strong>Telephone : </strong>  <a href="tel:079-66611011">079-66611011</a>  , <a href="tel:079-66614001">079-66614001</a> , <a href="tel:9825035735">9825035735</a></p><p><strong>E-Mail : </strong><a href="mailto:jignesh@irisspectra.com">jignesh@irisspectra.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>UV Business Service</h5>
<div class="card-body">
<p><strong>Address : </strong>6-Akash Complex, 16/2 Bhaktinagar Station Plot, Rajkot-360002</p><p><strong>Telephone : </strong>  <a href="tel:9825095759">9825095759</a>  , <a href="tel:9426451234">9426451234</a></p><p><strong>E-Mail : </strong><a href="mailto:uv.business7@gmail.com">uv.business7@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>SkyValue Infotech</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://www.google.com/maps/place/SkyValue+Infotech/@23.0432118,72.5858256,17z/data=!3m1!4b1!4m6!3m5!1s0x395e857af508b2d5:0xbf784a64a8f020aa!8m2!3d23.0432069!4d72.5880143!16s%2Fg%2F11ghp2mgxb" target="_blank">401 Mansarovar Complex, Naranpura Cross Road, Naranpura, Ahmedabad</a></p><p><strong>Telephone : </strong>  <a href="tel:8469320300">8469320300</a>  , <a href="tel:9601299234">9601299234</a></p><p><strong>E-Mail : </strong><a href="mailto:service@skyvalue.info">service@skyvalue.info</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>M B Infoware</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://www.google.com/maps/place/M+B+INFOWARE/@22.7302803,71.6300661,18.02z/data=!4m6!3m5!1s0x3959411b4d47d91d:0x7efabaa73ead2c32!8m2!3d22.7302682!4d71.6314332!16s%2Fg%2F11dxbw9zmz" target="_blank">Shop No.2, Lohana Vadi, Opp. Bala Hanuman Sardar Patel Road, Surendranagar 363001</a></p><p><strong>Telephone : </strong>  <a href="tel:9824285281">9824285281</a>  , <a href="tel:9428822650">9428822650</a></p><p><strong>E-Mail : </strong><a href="mailto:mbinfoware@gmail.com">mbinfoware@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Rise Techno Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://maps.app.goo.gl/yANuYurPws5wtH4Z9" target="_blank">S/F 208, Alakananda Complex, Opposite Petrol Pump Mujmahuda, Vadodara -390020</a></p><p><strong>Telephone : </strong>  <a href="tel:9824357705">9824357705</a>  , <a href="tel:7046099260">7046099260</a></p><p><strong>E-Mail : </strong><a href="mailto:risetech27@gmail.com">risetech27@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Khushi IT Services</h5>
<div class="card-body">
<p><strong>Address : </strong>05, Parag Apartment, Near Rubber Factory Circle, Meghani Circle Road, Bhavnagar- 364001</p><p><strong>Telephone : </strong>  <a href="tel:8530703050">8530703050</a> </p><p><strong>E-Mail : </strong><a href="mailto:khushiitservices@gmail.com">khushiitservices@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>
                                     <div id="haryana">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Haryana</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Digital Technology</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/YSqPVkBcnvWjYcxU7" target="_blank">Regd. Office: # 139, Ram Nagar, Tehsil Camp, Panipat Works:- # 1164, Sector-18, Panipat – 132103</a></p><p><strong>Telephone : </strong>  <a href="tel:8950325864">8950325864</a> </p><p><strong>E-Mail : </strong><a href="mailto:ricoh.dt@gmail.com">ricoh.dt@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Digital Technology</h5>
<div class="card-body">
<p><strong>Address : </strong>#203, Tower 3, TDI Espania, Sector 19, Sonipat – 131001</p><p><strong>Telephone : </strong>  <a href="tel:8950140282">8950140282</a> </p><p><strong>E-Mail : </strong><a href="mailto:ricoh.dt@gmail.com">ricoh.dt@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>SmartTech Office Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong>Shop No.3/7129,Parvatiya Colony,22,Feet Road Part 1,Faridabad-121005 <br>Shop No-1, Kinesis Building, HSML Complex, Opp BPCL Petrol Pump, Banipur Chowk, Bawal, Rewari, Haryana-123501</p><p><strong>Telephone : </strong>  <a href="tel:9971386999">9971386999</a> </p><p><strong>E-Mail : </strong><a href="mailto:ricoh.bawal@gmail.com">ricoh.bawal@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Horizon Systems and Communications Pvt Ltd</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://maps.google.com/maps?q=29.6872107%2C77.0021743&z=17&hl=en" target="_blank" >SCO 157, Sector 13, Main Market, Urban Estate, Karnal 132001</a></p><p><strong>Telephone : </strong>  <a href="tel:0184-2201001">0184-2201001</a>  , <a href="tel:0184-2200401">0184-2200401</a> , <a href="tel:9416031711">9416031711</a></p><p><strong>E-Mail : </strong><a href="mailto:alok_horizon@sify.com">alok_horizon@sify.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Digital Communication</h5>
<div class="card-body">
<p><strong>Address : </strong>1146/19 Hari Nagar, Near Chotu Ram Chowk, Rohtak -124001</p><p><strong>Telephone : </strong>  <a href="tel:7206641234">7206641234</a>  , <a href="tel:9034226908">9034226908</a></p><p><strong>E-Mail : </strong><a href="mailto:digitalcommrtk@gmail.com">digitalcommrtk@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Omega Technologies</h5>
<div class="card-body">
<p><strong>Address : </strong>100-The Mall, 1st Floor Ambala Cantt-133001</p><p><strong>Telephone : </strong>  <a href="tel:0171-2632200">0171-2632200</a>  , <a href="tel:9466400299">9466400299</a> , <a href="tel:9646136776">9646136776</a></p><p><strong>E-Mail : </strong><a href="mailto:mukesh.omegatech@gmail.com">mukesh.omegatech@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Sunrise Services</h5>
<div class="card-body">
<p><strong>Address : </strong>9/19,LGF, Spring Field Colony, Sector- 31, Faridabad</p><p><strong>Telephone : </strong>  <a href="tel:0129 3063099">0129 3063099</a>  , <a href="tel:9818198822">9818198822</a></p><p><strong>E-Mail : </strong><a href="mailto:sunriseservices2007@gmail.com">sunriseservices2007@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Sukhija communication</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/C9ukZdmFGCY4iLzU8" target="_blank">Shop No. 11, Sindhu Complex, Opposite Sector 15A, Kaimri Road, Hisar</a></p><p><strong>Telephone : </strong>  <a href="tel:9812301279">9812301279</a> </p><p><strong>E-Mail : </strong><a href="mailto:neeraj.sukhija@rediffmail.com">neeraj.sukhija@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>
                                     <div id="himachalpradesh">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Himachal Pradesh</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Image Communication Systems</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://maps.google.com/?q=30.708622,76.774300" target="_blank">Shop No. 7-8, MG Regency Complex, NH 21, Baddi</a></p><p><strong>Telephone : </strong>  <a href="tel:01795-245817">01795-245817</a>  , <a href="tel:9816020858">9816020858</a> , <a href="tel:9318920858">9318920858</a></p><p><strong>E-Mail : </strong><a href="mailto:imagebaddi@gmail.com">imagebaddi@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Suntech Systems</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://www.google.com/maps/place/SUNTECH+SYSTEMS/@32.2155536,76.3170166,17z/data=!3m1!4b1!4m6!3m5!1s0x391b515f04f40aad:0x89688b07250438ff!8m2!3d32.2155536!4d76.3192053!16s%2Fg%2F11sjtj91sh" target="_blank"> Near MC Office, Gurudwara Road, Dharmsala</a></p><p><strong>Telephone : </strong>  <a href="tel:01892227024">01892227024</a>  , <a href="tel:9418054687">9418054687</a> , <a href="tel:8091033350">8091033350</a></p><p><strong>E-Mail : </strong><a href="mailto:suntechsystem@rediffmail.com">suntechsystem@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Computer World</h5>
<div class="card-body">
<p><strong>Address : </strong>House No- 75/7, VPO Purana Bazar, Tehsil Sundernagar, Distt Mandi – 175018</p><p><strong>Telephone : </strong>  <a href="tel:8894681361">8894681361</a>  , <a href="tel:8219457106">8219457106</a></p><p><strong>E-Mail : </strong><a href="mailto:computerworldsundernagar@gmail.com">computerworldsundernagar@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Shri Shakti Digital Care</h5>
<div class="card-body">
<p><strong>Address : </strong>Gupta Bhawan, Adjacent to Ekant Bhawn, Khalini Mist Chambr, Shimla -171002</p><p><strong>Telephone : </strong>  <a href="tel:0177-2626009">0177-2626009</a>  , <a href="tel:98163-16104">98163-16104</a></p><p><strong>E-Mail : </strong><a href="mailto:rajesh.ricoh@gmail.com">rajesh.ricoh@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>
                                     <div id="jammuandkashmir">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Jammu and Kashmir</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Flash Automation</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/vxdBTcaZmTM9gPk69" target="_blank"># 78 /a, 2 nd Extension, Gandhinagar, Jammu 180004</a></p><p><strong>Telephone : </strong>  <a href="tel:09419122989">09419122989</a>  , <a href="tel:09419122990">09419122990</a></p><p><strong>E-Mail : </strong><a href="mailto:vaidricoh@rediffmail.com">vaidricoh@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Vision System</h5>
<div class="card-body">
<p><strong>Address : </strong>Opposite Sheynam Commmunity Hall GH Road Skara, Leh – 194101</p><p><strong>Telephone : </strong>  <a href="tel:9419117706">9419117706</a>  , <a href="tel:9906032677">9906032677</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Micropower Engineers Inc.</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/TzhFxPx7Cbm4eQZs9" target="_blank">1st Floor, Dar Building, Red Cross Road, Srinagar – 190001</a></p><p><strong>Telephone : </strong>  <a href="tel:0194-2481982">0194-2481982</a>  , <a href="tel:09419016799">09419016799</a> , <a href="tel:09419069092">09419069092</a></p><p><strong>E-Mail : </strong><a href="mailto:micro777@rediffmail.com">micro777@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Microworld Engineer</h5>
<div class="card-body">
<p><strong>Address : </strong>1st Floor, Budshah Complex, Kaker Bazar, Lal Chowk Srinagar 190001</p><p><strong>Telephone : </strong>  <a href="tel:09419061636">09419061636</a>  , <a href="tel:0729854023">0729854023</a> , <a href="tel:09419488990">09419488990</a></p><p><strong>E-Mail : </strong><a href="mailto:microworld11@gmail.com">microworld11@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Sparsh Technology</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/HqF14uge7ZDGwkux5" target="_blank">H.No. 51, Near Ram Darbar Mandir, Shastri Nagar, Jammu 180004</a></p><p><strong>Telephone : </strong>  <a href="tel:0191-2430486">0191-2430486</a>  , <a href="tel:09906376764">09906376764</a> , <a href="tel:09419144549">09419144549</a></p><p><strong>E-Mail : </strong><a href="mailto:sparshtech239@rediffmail.com">sparshtech239@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Tybro Agencies</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/KZPXDtBafneuyiWH9" target="_blank">Court Road, Srinagar</a></p><p><strong>Telephone : </strong>  <a href="tel:0194-2472082">0194-2472082</a>  , <a href="tel:9419007549">9419007549</a> , <a href="tel:99006805210">99006805210</a></p><p><strong>E-Mail : </strong><a href="mailto:tyagencies2006@rediffmail.com">tyagencies2006@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>United Technologies</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/WsBWteG5X7txS4w16" target="_blank"># 246, Street N-7, Talab Tilo, Jammu 180004</a></p><p><strong>Telephone : </strong>  <a href="tel:09419114628">09419114628</a>  , <a href="tel:09906237475">09906237475</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Ess Kay Trading Co</h5>
<div class="card-body">
<p><strong>Address : </strong>Madina Chowk, Gow Kadal, Srinagar 190001</p><p><strong>Telephone : </strong>  <a href="tel:9419010875">9419010875</a>  , <a href="tel:9797527543">9797527543</a></p><p><strong>E-Mail : </strong><a href="mailto:esktcorp@gmail.com">esktcorp@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Vision Systems</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/RPWKsfb37wDR9C3X8" target="_blank">Above AL-Asnaan Dental Clinic, Pandrethan NH-1, Near Badami Bagh, Srinagar</a></p><p><strong>Telephone : </strong>  <a href="tel:9419117701">9419117701</a>  , <a href="tel:9419117705">9419117705</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Vision Systems</h5>
<div class="card-body">
<p><strong>Address : </strong>H.No.84.Sector 11, Nanak Nagar, Jammu- 180004</p><p><strong>Telephone : </strong>  <a href="tel:9419117702">9419117702</a>  , <a href="tel:9419117703">9419117703</a></p><p><strong>E-Mail : </strong><a href="mailto:visionsystem.jk@gmail.com">visionsystem.jk@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>B Safe Enterprise</h5>
<div class="card-body">
<p><strong>Address : </strong>2nd Floor, Tarak Mall, MA Link Road,Munawarabad, Opp. Paris Automobiles, Srinagar</p><p><strong>Telephone : </strong>  <a href="tel:9419004717">9419004717</a> </p><p><strong>E-Mail : </strong><a href="mailto:bsafe.ent@gmail.com">bsafe.ent@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>
                                     <div id="jharkhand">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Jharkhand</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Atharv Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong>Municipal Market, Near Town Hall, Annada Chowk Hazaribag 825301</p><p><strong>Telephone : </strong>  <a href="tel:06546-266866">06546-266866</a>  , <a href="tel:9431140032">9431140032</a></p><p><strong>E-Mail : </strong><a href="mailto:niteesh_haz@yahoo.in">niteesh_haz@yahoo.in</a></p><p></p></div>
                </div>
                       </div>
                                            <!--<div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Gescon Controls</h5>
<div class="card-body">
<p><strong>Address : </strong>Room No. 4, 2nd Floor, Tiwari Bechar Building, Main Road, Bistupur, Jamshedpur</p><p><strong>Telephone : </strong>  <a href="tel:0657-6571225">0657-6571225</a>  , <a href="tel:9431187898">9431187898</a> , <a href="tel:9431993827">9431993827</a></p><p><strong>E-Mail : </strong><a href="mailto:gescon_controls@rediffmail.com">gescon_controls@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>-->
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Samrat Communication</h5>
<div class="card-body">
<p><strong>Address : </strong>33 Luby Circular Road, Near SSNLT Mahila College, Hirapur, Dhanbad, Jharkhand, 826001</p><p><strong>Telephone : </strong>  <a href="tel:0326-2209151">0326 -2209151</a>  , <a href="tel:0326-2209261">0326-2209261</a> , <a href="tel:09431121197">09431121197</a></p><p><strong>E-Mail : </strong><a href="mailto:samrat_communication@yahoo.com">samrat_communication@yahoo.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Krishna Agencies</h5>
<div class="card-body">
<p><strong>Address : </strong>203, Krishna Apartments, P.P Compound Ranchi 834001</p><p><strong>Telephone : </strong>  <a href="tel:0651-2330322">0651-2330322</a>  , <a href="tel:09334724874">09334724874</a> , <a href="tel:08228888810">08228888810</a></p><p><strong>E-Mail : </strong><a href="mailto:krishnaagencies@hotmail.com">krishnaagencies@hotmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Nirvana Tech Consultants India</h5>
<div class="card-body">
<p><strong>Address : </strong>224, New A.G.Co-operative Colony, Ranchi 834002 Jharkhand</p><p><strong>Telephone : </strong>  <a href="tel:651-2340202">651-2340202</a> </p><p><strong>E-Mail : </strong><a href="mailto:ricohcare@gmail.com">ricohcare@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Perfect Communication</h5>
<div class="card-body">
<p><strong>Address : </strong>445 P P Compound Ranchi 834001</p><p><strong>Telephone : </strong>  <a href="tel:0651-2331925">0651-2331925</a>  , <a href="tel:9431172071">9431172071</a> , <a href="tel:9431356595">9431356595</a></p><p><strong>E-Mail : </strong><a href="mailto:perfect_ricoh@yahoo.co.in">perfect_ricoh@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Rounak Industries</h5>
<div class="card-body">
<p><strong>Address : </strong>   Aashadeep Arcade, 2nd Floor, Road No. 4, Vikash Nagar, Katras Road, Dhanbad 826001</p><p><strong>Telephone : </strong>  <a href="tel:+91-7061921877">+91-7061921877</a>  , <a href="tel:+91-8340635500">+91-8340635500</a></p><p><strong>E-Mail : </strong><a href="mailto:alok.todi@outlook.com">alok.todi@outlook.com</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>
                                     <div id="karnataka">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Karnataka</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Branch Office Bangalore</h5>
<div class="card-body">
<p><strong>Address : </strong>Ground Floor, Prestige Towers, # 99 &amp; 100, Residency Road, BANGALORE – 560 025</p><p><strong>Telephone : </strong>  <a href="tel:41477620">41477620</a>  , <a href="tel:41477621">41477621</a></p><p><strong>E-Mail : </strong><a href="mailto:ril.info@minosha.in">ril.info@minosha.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>All n One Digital Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/6Muyb4HgDefv2pvK7" target="_blank">#296/2, 17th Cross, Sampige Road, Malleshwaram, Bangalore 560003</a></p><p><strong>Telephone : </strong>  <a href="tel:080- 41674888">080- 41674888</a> </p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>CEE GEE A</h5>
<div class="card-body">
<p><strong>Address : </strong>B.M. Road, Hassan 573201</p><p><strong>Telephone : </strong>  <a href="tel:0817-2268200">0817-2268200</a>  , <a href="tel:9844059385">9844059385</a></p><p><strong>E-Mail : </strong><a href="mailto:cgaent@gmail.com">cgaent@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>HI-TEK Marketing</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/Y6zEcWJTjzSSa6ecA" target="_blank">NO.10/11 Ramdoot Complex, Opp. Sawai Gandharva hall, Hubli 580029</a></p><p><strong>Telephone : </strong>  <a href="tel:0836-2254564">0836-2254564</a>  , <a href="tel:0836-2351534">0836-2351534</a> , <a href="tel:9980553001">9980553001</a></p><p><strong>E-Mail : </strong><a href="mailto:hitek.marketing@rediffmail.com">hitek.marketing@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Image Marketing</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/aQoxHWyCvHh3gih38" target="_blank">UGF59, Laxmi Complex, Club Road Hubli 580029</a></p><p><strong>Telephone : </strong>  <a href="tel:9448105508">9448105508</a> </p><p><strong>E-Mail : </strong><a href="mailto:imagemarketing25@gmail.com">imagemarketing25@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Omkar Office Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong>Shop No.3 (West Side), Ground Floor, Sri Hari Plaza, Beside SBM Bank, A.C.Street, Kappagal Road, Bellary 583103</p><p><strong>Telephone : </strong>  <a href="tel:9972022999">9972022999</a>  , <a href="tel:9035722999">9035722999</a></p><p><strong>E-Mail : </strong><a href="mailto:omkarofficesolutions@gmail.com">omkarofficesolutions@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Rai Sony &amp; Co.</h5>
<div class="card-body">
<p><strong>Address : </strong>No. 22, Akkipet Cross, Saurastrapet Bangalore 560 053</p><p><strong>Telephone : </strong>  <a href="tel:080-41124211">080-41124211</a>  , <a href="tel:9980523097">9980523097</a></p><p><strong>E-Mail : </strong><a href="mailto:sunilmehta007@yahoo.com">sunilmehta007@yahoo.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Sumukha Office Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong>#127, 2nd Floor, 10th Cross, Margosa Road, Malleswarm, Bangalore 560003</p><p><strong>Telephone : </strong>  <a href="tel:080-42046003">080-42046003</a>  , <a href="tel:9886126003">9886126003</a> , <a href="tel:9686666820">9686666820</a></p><p><strong>E-Mail : </strong><a href="mailto:venugopal@sumukhasolutions.com">venugopal@sumukhasolutions.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Unique Systems</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/1B52h2TAtFQk2jWq8" target="_blank">1st Floor, Raghu Mansion, Pumpwell, Mangalore – 575002</a></p><p><strong>Telephone : </strong>  <a href="tel:0824-4253333">0824-4253333</a>  , <a href="tel:0824-4265688">0824-4265688</a></p><p><strong>E-Mail : </strong><a href="mailto:uniquesystems18@gmail.com">uniquesystems18@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Excel Computer Systems</h5>
<div class="card-body">
<p><strong>Address : </strong>Ward No.03, CTS No.77/B2, Dharwadkar Building, Near Amir Talkies, Vijaypura, Bijapur 586101</p><p><strong>Telephone : </strong>  <a href="tel:9448122515">9448122515</a>  , <a href="tel:08352-259022">08352-259022</a> , <a href="tel:08352-240042">08352-240042</a></p><p><strong>E-Mail : </strong><a href="mailto:zdmulla8@gmail.com">zdmulla8@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Sumukha Office Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong>No. 13 &amp; 14, 2nd Floor, Karunodaya Building, 7th Main, Kalidasa Road, VV. Mohalla, Mysore – 570002.</p><p><strong>Telephone : </strong>  <a href="tel:0821-4242003">0821-4242003</a>  , <a href="tel:9886126003">9886126003</a> , <a href="tel:9686678003">9686678003</a></p><p><strong>E-Mail : </strong><a href="mailto:sos@sumukhasolutions.com">sos@sumukhasolutions.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Akshara Office Automation</h5>
<div class="card-body">
<p><strong>Address : </strong>No.263, 1st Floor, BCC Layout, 2nd Stage, Off.Chandra Layout, Vijayanagar, Bangalore, 560040</p><p><strong>Telephone : </strong>  <a href="tel:080-23181664">080-23181664</a>  , <a href="tel:09845340149">09845340149</a> , <a href="tel:09036870329">09036870329</a></p><p><strong>E-Mail : </strong><a href="mailto:aksharaoa@gmail.com">aksharaoa@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Innovative Business Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/XVUmRR5bGz5mrMY76" target="_blank">No. 128/1, 5th Main, ITI Layout, Kathriguppe Main Road, Banashnkari, III Stage Bangalore – 560085</a></p><p><strong>Telephone : </strong>  <a href="tel:+91-9845857465">+91-9845857465</a> </p><p><strong>E-Mail : </strong><a href="mailto:ibsnaveen@outlook.com">ibsnaveen@outlook.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Pragati Automations &amp; Services</h5>
<div class="card-body">
<p><strong>Address : </strong>No.188,4th Main, Vyalikaval Layout, Near Ganesh Garden, Vijayanagar, Bangalore – 560040</a></p><p><strong>Telephone : </strong>  <a href="tel:9448134592">9448134592</a> </p><p><strong>E-Mail : </strong><a href="mailto:pragatiautomations@gmail.com">pragatiautomations@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Pragati Automations and Services</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/yT92U1imrHZjZmabA" target="_blank">Shop no 2, Cantonment complex, Khanapur Road Camp, Belagavi – 590001</a></p><p><strong>Telephone : </strong>  <a href="tel:08314200075">08314200075</a>  , <a href="tel:9448134592">9448134592</a></p><p><strong>E-Mail : </strong><a href="mailto:pragatiautomations@gmail.com">pragatiautomations@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>
                                     <div id="kerala">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Kerala</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Aiswarya Systems</h5>
<div class="card-body">
<p><strong>Address : </strong>Room No. 25, Ist Floor, Revenue Tower, Adoor 691523</p><p><strong>Telephone : </strong>  <a href="tel:04734-227620">04734-227620</a>  , <a href="tel:04734-309320">04734-309320</a> , <a href="tel:9447027620">9447027620</a></p><p><strong>E-Mail : </strong><a href="mailto:aiswaryasystems@gmail.com">aiswaryasystems@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Intel Office Systems</h5>
<div class="card-body">
<p><strong>Address : </strong>69/2182,Naizam Arcade, Behind Punjab National Bank, Nadakkav,Calicut/Kozhikode -673006</p><p><strong>Telephone : </strong>  <a href="tel:9778538359">9778538359</a>  , <a href="tel:9447904265">9447904265</a></p><p><strong>E-Mail : </strong><a href="mailto:suvesh.ios@gmail.com">suvesh.ios@gmail.com</a> , <a href="mailto:murali2004.ios@gmail.com">murali2004.ios@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>M Trans Corporation</h5>
<div class="card-body">
<p><strong>Address : </strong>2nd Floor, 66/3692,D D Jacob Mall,M.G.Road, Ernakulam-682035</p><p><strong>Telephone : </strong>  <a href="tel:09633025226">09633025226</a>  , <a href="tel:0484-2364436">0484-2364436</a></p><p><strong>E-Mail : </strong><a href="mailto:mtranskerala@gmail.com">mtranskerala@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Aiswarya Systems</h5>
<div class="card-body">
<p><strong>Address : </strong>Aiswarya Bhavan, No 37, NCC Road, Ambalamukku, Trivandrum 695005</p><p><strong>Telephone : </strong>  <a href="tel:0471-3205008">0471-3205008</a>  , <a href="tel:0471-2439800">0471-2439800</a> , <a href="tel:9447027620">9447027620</a></p><p><strong>E-Mail : </strong><a href="mailto:office@aiswaryasystems.com">office@aiswaryasystems.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5> Aiswarya Systems</h5>
<div class="card-body">
<p><strong>Address : </strong>1st Floor, Vellaparambil Building, Kaloor, Kochi 682017</p><p><strong>Telephone : </strong>  <a href="tel:0484-2340213">0484-2340213</a>  , <a href="tel:0484-4035493">0484-4035493</a></p><p><strong>E-Mail : </strong><a href="mailto:aiswaryasystems@gmail.com">aiswaryasystems@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Bright Marketing Company</h5>
<div class="card-body">
<p><strong>Address : </strong>2nd Floor, Dasaradha towers, Kalmandapam, Palakad 678501</p><p><strong>Telephone : </strong>  <a href="tel:0491-2531747">0491-2531747</a>  , <a href="tel:9387070311">9387070311</a> , <a href="tel:9388870311">9388870311</a></p><p><strong>E-Mail : </strong><a href="mailto:kerala@brightdigiworld.com">kerala@brightdigiworld.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Corona Copier</h5>
<div class="card-body">
<p><strong>Address : </strong>Ist Floor, P.K.Tower, Opp.Tirur Road, Kuttippuram, Malappuram 679571</p><p><strong>Telephone : </strong>  <a href="tel:0494-2609022">0494-2609022</a>  , <a href="tel:9446503400">9446503400</a></p><p><strong>E-Mail : </strong><a href="mailto:coronacopier@yahoo.in">coronacopier@yahoo.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Creative Systems</h5>
<div class="card-body">
<p><strong>Address : </strong>2013/B, Church Road, Mullackal, Alappuzha 688011</p><p><strong>Telephone : </strong>  <a href="tel:0477-2254334">0477-2254334</a>  , <a href="tel:9446445152">9446445152</a> , <a href="tel:9446045152">9446045152</a></p><p><strong>E-Mail : </strong><a href="mailto:creativesystemsalpy@gmail.com">creativesystemsalpy@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Encore Marketing</h5>
<div class="card-body">
<p><strong>Address : </strong>Room no. 56, Suharsha tower, Near Co-Operative Hospital, Shoranur road, Thrissur 680001</p><p><strong>Telephone : </strong>  <a href="tel:0487-2323990">0487-2323990</a>  , <a href="tel:9447707400">9447707400</a></p><p><strong>E-Mail : </strong><a href="mailto:jayalalcalicut@yahoo.com">jayalalcalicut@yahoo.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Encore Marketing</h5>
<div class="card-body">
<p><strong>Address : </strong>Alpha chambers, Near Sannidhanam Tourist home, Caltex, Kannur 670002</p><p><strong>Telephone : </strong>  <a href="tel:0497-2704477">0497-2704477</a>  , <a href="tel:9495060666">9495060666</a></p><p><strong>E-Mail : </strong><a href="mailto:jayalalcalicut@yahoo.com">jayalalcalicut@yahoo.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Encore Marketing</h5>
<div class="card-body">
<p><strong>Address : </strong>IInd Floor, Sharara Building, Behind Chemmannur Jewelers, Mavoor Road, Calicut 673004</p><p><strong>Telephone : </strong>  <a href="tel:0495-2723467">0495-2723467</a>  , <a href="tel:0495-2727467">0495-2727467</a> , <a href="tel:09447123152">09447123152</a></p><p><strong>E-Mail : </strong><a href="mailto:jayalalcalicut@yahoo.com">jayalalcalicut@yahoo.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>GM Services</h5>
<div class="card-body">
<p><strong>Address : </strong>KMC XII/ 1291 G, Manorama Junction, Erayilkadavu Road, Kottayam 686001</p><p><strong>Telephone : </strong>  <a href="tel:0481-2303524">0481-2303524</a>  , <a href="tel:9495164224">9495164224</a></p><p><strong>E-Mail : </strong><a href="mailto:gmservicektm@gmail.com">gmservicektm@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Kadavil Infotek</h5>
<div class="card-body">
<p><strong>Address : </strong>Kodavilinfotek S 2, Cyrils Tower, Behind Collectorate, Railway Station Road, Kottayam 686001</p><p><strong>Telephone : </strong>  <a href="tel:0481- 2569980">0481- 2569980</a>  , <a href="tel:9446898105">9446898105</a></p><p><strong>E-Mail : </strong><a href="mailto:kadavilinfotek@yahoo.co.in">kadavilinfotek@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Ram’s Technologies &amp; Mktg</h5>
<div class="card-body">
<p><strong>Address : </strong>AJ Building, Opp. Dhanalekshmi Bank, Cotton Hill Road Vazhuthacaud,Thycaud P.O Thiruvananthapuram 695014</p><p><strong>Telephone : </strong>  <a href="tel:0471- 4066611">0471- 4066611</a>  , <a href="tel:0471-6056611">0471-6056611</a> , <a href="tel:8129552211">8129552211</a></p><p><strong>E-Mail : </strong><a href="mailto:saji@ramskerala.com">saji@ramskerala.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Stellar Digitech</h5>
<div class="card-body">
<p><strong>Address : </strong>4/233, Eravath Lane, Chelakkottukara, East Fort P.O, Thrissur 680005</p><p><strong>Telephone : </strong>  <a href="tel:0487-2442263">0487-2442263</a>  , <a href="tel:09567877767">09567877767</a></p><p><strong>E-Mail : </strong><a href="mailto:stellardigitech@gmail.com">stellardigitech@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>MGS Office Supplies Pvt. Ltd.</h5>
<div class="card-body">
<p><strong>Address : </strong>Elachil Complex, 10/554B, Kochangadi, Thiruvaniyoor PO, Ernakulam – 682308</p><p><strong>Telephone : </strong>  <a href="tel:+91-7025278662">+91-7025278662</a> </p><p><strong>E-Mail : </strong><a href="mailto:basil@mgsllcoman.com">basil@mgsllcoman.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Netz Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong>Sai Deepâ€?KGRWA-189, Temple Road, Pipinmoodu, Sastamangalam Post, Thiruvanathapuram 695 010</p><p><strong>Telephone : </strong>  <a href="tel:9847337489">9847337489</a>  , <a href="tel:9349960160">9349960160</a></p><p><strong>E-Mail : </strong><a href="mailto:netzsolutionstvm@gmail.com">netzsolutionstvm@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Logtech Systems</h5>
<div class="card-body">
<p><strong>Address : </strong>TC 12/67,Opp.Lourdes Church, P.M.G.,Pattom Palace, Thiruvanathapuram -695004</p><p><strong>Telephone : </strong>  <a href="tel:9447060600">9447060600</a>  , <a href="tel:0417 2339200">0417 2339200</a> , <a href="tel:04172339201">04172339201</a></p><p><strong>E-Mail : </strong><a href="mailto:logtechtrivandrum@gmail.com">logtechtrivandrum@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Benaya Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong>No 2456 B2, Bavaraparambu Road, Thammanam, Kochi – 682032</p><p><strong>Telephone : </strong>  <a href="tel:813899887">813899887</a>  , <a href="tel:9447039682">9447039682</a> , <a href="tel:9061729900">9061729900</a></p><p><strong>E-Mail : </strong><a href="mailto:benayasolutions@gmail.com">benayasolutions@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>
                                     <div id="madhyapradesh">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Madhya Pradesh</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>K2 Technology</h5>
<div class="card-body">
<p><strong>Address : </strong>LG-7, Vidyapati Complex, 17 Race Course Road, Indore 452001</p><p><strong>Telephone : </strong>  <a href="tel:0731-2533330">0731-2533330</a>  , <a href="tel:9826988870">9826988870</a> , <a href="tel:9425070680">9425070680</a></p><p><strong>E-Mail : </strong><a href="mailto:k2_technology@yahoo.co.in">k2_technology@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Nam Systems</h5>
<div class="card-body">
<p><strong>Address : </strong>Plot No 36 E, Mazzanine Floor, Behind G K Palace Hotel, Zone-2, M P Nagar, Bhopal 462011</p><p><strong>Telephone : </strong>  <a href="tel:0755- 2551079">0755- 2551079</a>  , <a href="tel:9425300089">9425300089</a> , <a href="tel:9425300089">9425300089</a></p><p><strong>E-Mail : </strong><a href="mailto:namsystems@gmail.com">namsystems@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Saibaba Electronic System</h5>
<div class="card-body">
<p><strong>Telephone : </strong>  Plot No. 4, “SHANTI BHWAN”, Near Hotel Louts, Zone-1, MP Nagar Bhopal 462021  , <a href="tel:0755-2574890">0755-2574890</a> , <a href="tel:0755-3012313">0755-3012313</a>,  <a href="tel:+91-9425005380">+91-9425005380</a></p><p><strong>E-Mail : </strong><a href="mailto:randhir.patel@saibabaelectronic.com">randhir.patel@saibabaelectronic.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Sudhir Book Center</h5>
<div class="card-body">
<p><strong>Address : </strong>2/JDA Market, Radhi Chowki, Gohalpur Jabalpur 482002</p><p><strong>Telephone : </strong>  <a href="tel:0761-4032537">0761-4032537</a>  , <a href="tel:9425386599">9425386599</a></p><p><strong>E-Mail : </strong><a href="mailto:sudhir.pandey26@yahoo.co.in">sudhir.pandey26@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Sonu Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong>44, Manik Vilas Colony, Near Landmark Hotel, City Center, Gwalior – 474001</p><p><strong>Telephone : </strong>  <a href="tel:+91-8435965984">+91-8435965984</a> </p><p><strong>E-Mail : </strong><a href="mailto:sonuenterprises.gwl@gmail.com">sonuenterprises.gwl@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Techworth Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong>H-9, Purvanchal Phase II, Khajuri Kalan Road, Piplani, BHEL, Bhopal, 462021</p><p><strong>Telephone : </strong>  <a href="tel:0755 2684072">0755 2684072</a>  , <a href="tel:09826420261">09826420261</a></p><p><strong>E-Mail : </strong><a href="mailto:tw.digitalworld@gmail.com">tw.digitalworld@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Fortune Corporation</h5>
<div class="card-body">
<p><strong>Address : </strong>No. 10/C, Zone 2, SBI Colony, Mp Nagar, Bhopal-462023</p><p><strong>Telephone : </strong>  <a href="tel:+91-9827055088">+91-9827055088</a> </p><p><strong>E-Mail : </strong><a href="mailto:fortune_corporation@yahoo.co.in">fortune_corporation@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Seva Cop</h5>
<div class="card-body">
<p><strong>Address : </strong>287, South Shanti Nagar Mhow-Pitampur Road, Mhow Distt. Indore, Madhya Pradesh</p><p><strong>Telephone : </strong>  <a href="tel:+91 85188 84339">+91 85188 84339</a>  , <a href="tel:+91 89669 22365">+91 89669 22365</a></p><p><strong>E-Mail : </strong><a href="mailto:sevacop@gmail.com">sevacop@gmail.com</a> , <a href="mailto:info@sevacop.com">info@sevacop.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>United Copiers</h5>
<div class="card-body">
<p><strong>Address : </strong>38, Jaora Compound,  Jethwa chamber,  Opp. MY Hospital, Indore</p><p><strong>Telephone : </strong>  <a href="tel:8103349299">8103349299</a> </p><p><strong>E-Mail : </strong><a href="mailto:unitedcopierindore@gmail.com">unitedcopierindore@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Copier Concept</h5>
<div class="card-body">
<p><strong>Address : </strong>96-B, Laoknayak Nagar, Dhar Road, Indore – 452002</p><p><strong>Telephone : </strong>  <a href="tel:9827230236">9827230236</a>  , <a href="tel:7987764573">7987764573</a></p><p><strong>E-Mail : </strong><a href="mailto:copier.concept@gmail.com">copier.concept@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Shradha Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong>Muktiyarganj, Maruti Nagar, Bardhadeeh Road, Satna – 485001</p><p><strong>Telephone : </strong>  <a href="tel:8839448386">8839448386</a>  , <a href="tel:9893170416">9893170416</a></p><p><strong>E-Mail : </strong><a href="mailto:vivek25681@gmail.com">vivek25681@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Sillicon Valley</h5>
<div class="card-body">
<p><strong>Address : </strong>Shop No: 2, Samdhariya Yatri Nivas, Near 2nd Bridge, Railway station road, Civil Lines, Jabalpur</p><p><strong>Telephone : </strong>  <a href="tel:9827087588">9827087588</a>  , <a href="tel:7987848704">7987848704</a> , <a href="tel:0761-4035505">0761-4035505</a></p><p><strong>E-Mail : </strong><a href="mailto:siliconvalley_group@yahoo.co.in">siliconvalley_group@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>
      <div id="maharashtra">
  <div class="col-md-12" style="padding-top: 13px;">
    <h2 class="name-href c_heading mt-5">Maharashtra</h2>
    <div class="row gy-4">
      <div data-attribute="" class="col-md-4">
        <div class="card location-card">
          <h5>Branch Office Mumbai</h5>
          <div class="card-body">
            <p>
              <strong>Address : </strong>4th Floor, Right Hand Side, Wing A,
Indiana House, Makwana Road,
Marol Naka, Andheri East, Mumbai – 400059
            </p>
            <p>
              <strong>Telephone : </strong>
              <a href="tel:+91 22 66833000">+91 22 66833000</a> 
            </p>
            <p>
              <strong>E-Mail : </strong>
              <a href="mailto:ril.info@minosha.in">ril.info@minosha.in</a>
            </p>
            <p></p>
          </div>
        </div>
      </div>
      <div data-attribute="" class="col-md-4">
        <div class="card location-card">
          <h5>Bon Moyer Computers Pvt Ltd</h5>
          <div class="card-body">
            <p>
              <strong>Address : </strong>182, Deluxe House,
Modi Street,Fort,Mumbai Suburban
Mumbai Suburban -400001
            </p>
            <p>
              <strong>Telephone : </strong>
              <a href="tel:022 22644556">022 22644556</a> , <a href="tel:022 22642270">022 226422702270</a> , <a href="tel:022 22640672">022 226406720672</a> , <a href="tel:022 22647614">022 22647614</a>
            </p>
            <p></p>
          </div>
        </div>
      </div>
      <div data-attribute="" class="col-md-4">
        <div class="card location-card">
          <h5>Subham Enterprises</h5>
          <div class="card-body">
            <p>
              <strong>Address : </strong>202,Bldg no.4
Siddhachal PH VIII,Near Hanuman Mandir
Vasant Vihar No.2,Thane – 400607
            </p>
            <p>
              <strong>Telephone : </strong>
              <a href="tel:9892409559">9892409559</a> , <a href="tel:9967029881">9967029881</a> 
            </p>
            <p><strong>Email : </strong><a href="mailto:prasad.raghuwender@gmail.com">prasad.raghuwender@gmail.com</a></p>
          </div>
        </div>
      </div>
      <div data-attribute="" class="col-md-4">
        <div class="card location-card">
          <h5>Navmi Enterprises</h5>
          <div class="card-body">
            <p>
              <strong>Address : </strong>Floor-1,6 ,Plot-122N,
Vithabai Vithal Chawl,Kesharinathbuwa Bhaye Marg , Amar Prem Chk,Worli Koliwada,Worli Colony,Mumbai City-400030
            </p>
            <p>
              <strong>Telephone : </strong>
              <a href="tel:9223497357">9223497357</a> 
            </p>
            <p><strong>Email : </strong><a href="mailto:navmi.ent@gmail.com">navmi.ent@gmail.com</a></p>
          </div>
        </div>
      </div>
      <div data-attribute="" class="col-md-4">
        <div class="card location-card">
          <h5>Branch Office Pune</h5>
          <div class="card-body">
            <p>
              <strong>Address : </strong>Galaxy Gardens, 2nd Floor,
S.No. 479 / 480 A,
Behind Gera Sterling
North Main Road
Koregaon Park
Pune-411001
            </p>
            <p>
              <strong>Telephone : </strong>
              <a href="tel:020 – 67280900">020 – 67280900</a>
            <p><strong>Email : </strong><a href="mailto:ril.info@minosha.in">ril.info@minosha.in</a></p>
          </div>
        </div>
      </div>
      <div data-attribute="" class="col-md-4">
        <div class="card location-card">
          <h5>Atharva Computers</h5>
          <div class="card-body">
            <p>
              <strong>Address : </strong>206 Omkar Complex, Khardekar Stop, 
Ausa Road, Latur 413 531
            </p>
            <p>
              <strong>Telephone : </strong>
              <a href="tel:02382-226314">02382-226314</a> , <a href="tel:02382-241383">02382-241383</a> , <a href="tel:9422072976">9422072976</a> 
            </p>
            <p><strong>Email : </strong><a href="mailto:navmi.ent@gmail.com">navmi.ent@gmail.com</a></p>
          </div>
        </div>
      </div>
      <div data-attribute="" class="col-md-4">
        <div class="card location-card">
          <h5>Business Machines</h5>
          <div class="card-body">
            <p>
              <strong>Address : </strong>50, Premnagar,
Primprala Road,
Jalgaon 425 002
Maharashtra</p>
            <p>
              <strong>Telephone : </strong>
              <a href="tel:9766361871">9766361871</a> , <a href="tel:7588648453">7588648453</a>
            </p>
             <p><strong>Email : </strong><a href="mailto:lathi_atul@rediffmail.com">lathi_atul@rediffmail.com</a></p>
          </div>
        </div>
      </div>
                                                  <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Business Solutions Corporation</h5>
<div class="card-body">
<p><strong>Address : </strong>House No. 191, Near MAFCO Compound, Janwadi, Ahead of Gokhalenagar, Pune 411016</p>
<p><strong>Telephone : </strong>  <a href="tel:020-25653456">020-25653456</a>  , <a href="tel:9422004282">9422004282</a> , <a href="tel:7720903456">7720903456</a></p><p><strong>E-Mail : </strong><a href="mailto:bsc.pune@yahoo.co.in">bsc.pune@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Ace Brain Systems And Software Pvt. Ltd</h5>
<div class="card-body">
<p><strong>Address : </strong>1559, Sadashive Peth, Opp Suyash Hotel, Pune 411030</p>
<p><strong>Telephone : </strong>  <a href="tel:9226167890">9226167890</a>  , <a href="tel:9850065222">9850065222</a></p><p><strong>E-Mail : </strong><a href="mailto:sarang@acebrain.com">sarang@acebrain.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Copy Care</h5>
<div class="card-body">
<p><strong>Address : </strong>Plot No.62, Surana Nagar, Behind Hotel Yashodeep, Jalna Road, Aurangabad 431 005</p>
<p><strong>Telephone : </strong>  <a href="tel:9326182838">9326182838</a>  , <a href="tel:0240-6562403">0240-6562403</a></p><p><strong>E-Mail : </strong><a href="mailto:hemant_lavekar@yahoo.co.in">hemant_lavekar@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Charkha Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong>Ground Floor, Shop no.7, Jahangirdar Chambers, Tilak Path Aurangabad 431001</p>
<p><strong>Telephone : </strong>  <a href="tel:9422884789">9422884789</a>  , <a href="tel:0240 2330956">0240 2330956</a></p><p><strong>E-Mail : </strong><a href="mailto:charkha.electronics65@gmail.com">charkha.electronics65@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Dynamic Automation</h5>
<div class="card-body">
<p><strong>Address : </strong>2, Avani Heights, Holkar Marg, Opp. Suyash Hospital, Tidke Colony Nashik 422 001</p>
<p><strong>Telephone : </strong>  <a href="tel:0253-2572073">0253-2572073</a>  , <a href="tel:0253-2572074">0253-2572074</a> , <a href="tel:9028058138">9028058138</a></p><p><strong>E-Mail : </strong><a href="mailto:mahendra@dynamicautomation.co.in">mahendra@dynamicautomation.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Mrunal Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong>Kusum, Sawta Mali Nagar Amrutdham, Mumbai Agra Road Panchwati â€“ NASHIK â€“ 422 003</p>
<p><strong>Telephone : </strong>  <a href="tel:9423179568">9423179568</a> </p><p><strong>E-Mail : </strong><a href="mailto:mrunalenterprisesnsk@gmail.com">mrunalenterprisesnsk@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Reliable Automation</h5>
<div class="card-body">
<p><strong>Address : </strong>8, NIT Layout, 2, Shivdutta Apartment, Behind Shree Radhe Mangalam Hall, Pratap Nagar, Ring Road, Nagpur â€“ 440 022</p>
<p><strong>Telephone : </strong>  <a href="tel:9822565123">9822565123</a>  , <a href="tel:8007816267">8007816267</a></p><p><strong>E-Mail : </strong><a href="mailto:choudharysam@yahoo.com">choudharysam@yahoo.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Sri Balaji Imaging Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong>Ground Floor, 69, NHBCS Layout, 3rd Main Road, Prashanthnagar, Mangalore – 560079</p>
<p><strong>Telephone : </strong>  <a href="tel:9448460992">9448460992</a>  , <a href="tel:0824-2492946">0824-2492946</a></p><p><strong>E-Mail : </strong><a href="mailto:r_nbaggan@yahoo.com">r_nbaggan@yahoo.com</a> , <a href="mailto:balaji123solutions@yahoo.com">balaji123solutions@yahoo.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Sai Computers</h5>
<div class="card-body">
<p><strong>Address : </strong>Off. Shop No. 6, Nath Pride Complex Near Civil Hospital Solapur â€“ 413 003 Maharashtra</p>
<p><strong>Telephone : </strong>  <a href="tel:9595080679">9595080679</a> </p><p><strong>E-Mail : </strong><a href="mailto:saicomputers.sholapur@gmail.com">saicomputers.sholapur@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Mahalaxmi Sales Corporation</h5>
<div class="card-body">
<p><strong>Address : </strong>First Floor, Shop No.17, Labshetwar Complex, Malegaon Road, Ulhasnagar, Nanded – 431605</p>
<p><strong>Telephone : </strong>  <a href="tel:9860910054">9860910054</a>  , <a href="tel:8600482248">8600482248</a></p><p><strong>E-Mail : </strong><a href="mailto:mahalaxmisalescorporation.ned@gmail.com">mahalaxmisalescorporation.ned@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Siya Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong>Office 6&amp;7, Center Point, Opposite Govt Milk Dairy Bus Stop, Off Ramanand Colony Road, Near Municipal corporation Ward Office, Kranti Chowk, Aurangabad 431005</p>
<p><strong>Telephone : </strong>  <a href="tel:0240-2353969">0240-2353969</a>  , <a href="tel:8275086669">8275086669</a> , <a href="tel:8275086667">8275086667</a></p><p><strong>E-Mail : </strong><a href="mailto:siyaenterprises.au@gmail.com">siyaenterprises.au@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5> Swastik Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong>1, Omkar Residency, ZP-Sainik School Road Behind Karad Urban Bank, Sadar Bazar, Satara â€“ 415 001, Maharashtra</p>
<p><strong>Telephone : </strong>  <a href="tel:9422401608">9422401608</a> </p><p><strong>E-Mail : </strong><a href="mailto:sachin.ricoh@gmail.com">sachin.ricoh@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Tech Solution</h5>
<div class="card-body">
<p><strong>Address : </strong>Office No. 1, Building No. 7, Samata Nagar, Opp JK Gram, Phokharan Road No. 1, Thane (W) – 400 606</p>
<p><strong>Telephone : </strong>  <a href="tel:8600143636">8600143636</a>  , <a href="tel:9819170202">9819170202</a></p><p><strong>E-Mail : </strong><a href="mailto:techsolutioninfo@yahoo.in">techsolutioninfo@yahoo.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Vibrant Infotech</h5>
<div class="card-body">
<p><strong>Address : </strong>1st Floor, B-106, Sai Pooja, Kasturi Park, Navghar Road, Bhayander East, Thane – 401105</p>
<p><strong>Telephone : </strong>  <a href="tel:9819373151">9819373151</a>  , <a href="tel:9370667838">9370667838</a></p><p><strong>E-Mail : </strong><a href="mailto:vibrantinfotech@gmail.com">vibrantinfotech@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Yash Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong>Shanti Sadan, Flat No. 12, Opp. Police Head Quarter, Sadubhau Gosavi Marg, Sangli 416418</p>
<p><strong>Telephone : </strong>  <a href="tel:0233-2303847">0233-2303847</a>  , <a href="tel:9822109549">9822109549</a></p><p><strong>E-Mail : </strong><a href="mailto:yash_sent@yahoo.com">yash_sent@yahoo.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Nirmiti Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong>Shop No 396, Ghankar Lane, Near Saibaba Mandir, Raviwar Peth Nashik 422001</p>
<p><strong>Telephone : </strong>  <a href="tel:0253-6900600">0253-6900600</a>  , <a href="tel:9822022600">9822022600</a></p><p><strong>E-Mail : </strong><a href="mailto:nirmiticmyk@gmail.com">nirmiticmyk@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Raut Copier Services</h5>
<div class="card-body">
<p><strong>Address : </strong>06, Gokul Park Apartment,   Manav Mandir Complex, Ambadi Road, Vasai(W), District Palghar-401202</p>
<p><strong>Telephone : </strong>  <a href="tel:88888274054">88888274054</a> </p><p><strong>E-Mail : </strong><a href="mailto:rautcopier@gmail.com">rautcopier@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Sai Automation</h5>
<div class="card-body">
<p><strong>Address : </strong>C 201 Raj Chambers,   Near Kothala Stand, Ahmednagar – 414001 Maharashtra</p>
<p><strong>Telephone : </strong>  <a href="tel:0241-2325999">0241-2325999</a>  , <a href="tel:9822654268">9822654268</a></p><p><strong>E-Mail : </strong><a href="mailto:pdpawar@yahoo.co.in">pdpawar@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Nice Copier</h5>
<div class="card-body">
<p><strong>Address : </strong>Shop No 2, Vitthal Park Apartment, Radhanagri road,Sane Guruji Vasahat, Kolhapur, 416012</p>
<p><strong>Telephone : </strong>  <a href="tel:9766999917">9766999917</a>  , <a href="tel:0231-2324980">0231-2324980</a> , <a href="tel:9923239119">9923239119</a></p><p><strong>E-Mail : </strong><a href="mailto:nicecopier@gmail.com">nicecopier@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Imprimo Business Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong>2 Ashtavinayak Apartment, Savarkar Nagar, Wagale Estate, Thane West, Thane – 400606</p>
<p><strong>Telephone : </strong>  <a href="tel:8433579520">8433579520</a>  , <a href="tel:9323650089">9323650089</a></p><p><strong>E-Mail : </strong><a href="mailto:imprimobs@gmail.com">imprimobs@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Pulse Marketing</h5>
<div class="card-body">
<p><strong>Address : </strong>Unit no.12,Heera Panna Ind. Estate, Near Virvani Ind. Estate, Off Aarey Road, Goregoan ( E ). Mumbai -400063</p>
<p><strong>Telephone : </strong>  <a href="tel:+91-22-49724562">+91-22-49724562</a>  , <a href="tel:+91-22-49726095">+91-22-49726095</a> , <a href="tel:+91-9824179934">+91-9824179934</a>,  <a href="tel:+91-7433896475">+91-7433896475</a></p><p><strong>E-Mail : </strong><a href="mailto:vishnu@pulsevapi.com">vishnu@pulsevapi.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Delta Technologies</h5>
<div class="card-body">
<p><strong>Address : </strong>2nd Floor, Office no.219/220, Rajdeep Galleria, Above Axis Bank, Ponda, North Goa – 403401</p>
<p><strong>Telephone : </strong>  <a href="tel:8888886235">8888886235</a>  , <a href="tel:0832-2313307">0832-2313307</a> , <a href="tel:0832-2438689">0832-2438689</a></p><p><strong>E-Mail : </strong><a href="mailto:vinayak@deltagoa.com">vinayak@deltagoa.com</a></p><p></p></div>
                </div>
                       </div>
    </div>
  </div>
</div>
    <div id="manipur">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Manipur</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Penta Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/sAnhPT8MMpgLBTBA9" target="_blank">Babupara, Opp. Telephone Bhawan, Imphal, Manipur 795001</a></p>
<p><strong>Telephone : </strong>  <a href="tel:0385-2440367">0385-2440367</a>  , <a href="tel:0385-2401198">0385-2401198</a> , <a href="tel:9436021158">9436021158</a></p><p><strong>E-Mail : </strong><a href="mailto:indrapenta@yahoo.co.in">indrapenta@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>
                                     <div id="meghalaya">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Meghalaya</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Techweb</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://maps.app.goo.gl/D1KyRJRMaHZiEcPR8" target="_blank">Zara’s Arcade, Opp Kadim’s Show Room, Keating Road, Shillong 1</a></p>
<p><strong>Telephone : </strong>  <a href="tel:0364-2242322">0364-2242322</a>  , <a href="tel:0364-2306102">0364-2306102</a> , <a href="tel:9436325154">9436325154</a></p><p><strong>E-Mail : </strong><a href="mailto:sanjay.shillong@gmail.com">sanjay.shillong@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>
                                     <div id="mizoram">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Mizoram</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>AR-EM Agencies</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://maps.app.goo.gl/PLdb6cvxSuEAAAw88" target="_blank">Opp Dawrpui church, Barabazar, Aizawl</a></p>
<p><strong>Telephone : </strong>  <a href="tel:0389-2326781">0389-2326781</a>  , <a href="tel:0389-2328167">0389-2328167</a> , <a href="tel:9436140282">9436140282</a></p><p><strong>E-Mail : </strong><a href="mailto:aremagencies@rediffmail.com">aremagencies@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>
                                     <div id="nagaland">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Nagaland</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Beits Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://maps.app.goo.gl/nUuwmj8fh34jVnbW8" target="_blank">Peraciezie,High School Road, Kohima Kohima-797001</a></p>
<p><strong>Telephone : </strong>  <a href="tel:9863566602">9863566602</a>  , <a href="tel:7005463982">7005463982</a></p><p><strong>E-Mail : </strong><a href="mailto:beitsenterprises@gmail.com">beitsenterprises@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Xplore</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://maps.app.goo.gl/3yJhaajbd5wnJa6GA" target="_blank">G2, Merry Villa Complex, Opp. World of Titan NYAMO, Lotha Road, Dimapur 797112</a></p>
<p><strong>Telephone : </strong>  <a href="tel:03862-226592">03862-226592</a>  , <a href="tel:03862-224415">03862-224415</a></p><p><strong>E-Mail : </strong><a href="mailto:xplore@xplore.ind.in">xplore@xplore.ind.in</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>
      <div id="orissa">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Orissa</h2>
                <div class="row gy-4">
           
                                                            
                                            <!--<div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Maxim Systems</h5>
<div class="card-body">
<p><strong>Address : </strong>Plot No. 481/5257, 1st Floor, Nageswar Tangi Bhubaneswar 751002</p>
<p><strong>Telephone : </strong>  <a href="tel:0674-2433872">0674-2433872</a>  , <a href="tel:9937085114">9937085114</a></p><p><strong>E-Mail : </strong><a href="mailto:maxim_systems@rediffmail.com">maxim_systems@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Life Liner Private Limited</h5>
<div class="card-body">
<p><strong>Address : </strong>HIG-142,Phase-II C S pur,PO-Sailashree Vihar Khorda,Bhubaneswar-751021</p>
<p><strong>Telephone : </strong>  <a href="tel:9886699097">9886699097</a> </p><p><strong>E-Mail : </strong><a href="mailto:info@lifeliner.in">info@lifeliner.in</a></p><p></p></div>
                </div>
                       </div>-->
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Maxim Systems</h5>
<div class="card-body">
<p><strong>Address : </strong>Opp.A.Sahu Petrol Pump, Hatatota Road, Talcher, Angul 759107</p>
<p><strong>Telephone : </strong>  <a href="tel:9937085114">9937085114</a> </p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Microtel</h5>
<div class="card-body">
<p><strong>Address : </strong>Anand Plaza Complex, 3rd Floor, Room No-3/8, Cuttack Road, Bhubaneshwar 753006</p>
<p><strong>Telephone : </strong>  <a href="tel:0674-3293569">0674-3293569</a>  , <a href="tel:9090000090">9090000090</a> , <a href="tel:9337756354">9337756354</a></p><p><strong>E-Mail : </strong><a href="mailto:Microtel_ricoh@yahoo.co.in">Microtel_ricoh@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Rudra Solar And It Solution</h5>
<div class="card-body">
<p><strong>Address : </strong>C/o- Subash Chandra Gochhayat, Kadampara, P.O-Dadhibamanpur, 42 Mouza, Cuttack – 754112</p>
<p><strong>Telephone : </strong>  <a href="tel:9338798414">9338798414</a>  , <a href="tel:9439855561">9439855561</a></p><p><strong>E-Mail : </strong><a href="mailto:rudrasolar007@gmail.com">rudrasolar007@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <!--<div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>P. R. Associates</h5>
<div class="card-body">
<p><strong>Address : </strong>C/56, 1st Floor, Koel Nagar 769014</p>
<p><strong>Telephone : </strong>  <a href="tel:9437045590">9437045590</a> </p><p></p></div>
                </div>
                       </div>-->
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>R.K. Traders</h5>
<div class="card-body">
<p><strong>Address : </strong>Meher Complex K.M. Road Jharsuguda 768202</p>
<p><strong>Telephone : </strong>  <a href="tel:09337317569">09337317569</a>  , <a href="tel:09861352460">09861352460</a></p><p><strong>E-Mail : </strong><a href="mailto:rktraders_sbp@yahoo.com">rktraders_sbp@yahoo.com</a></p><p></p></div>
                </div>
                       </div>
                                            <!--<div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>S.S.Techno Solution</h5>
<div class="card-body">
<p><strong>Address : </strong>Chandikhole Jajpur 755049</p>
<p><strong>Telephone : </strong>  <a href="tel:9437163574">9437163574</a> </p><p></p></div>
                </div>
                       </div>-->
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Technics</h5>
<div class="card-body">
<p><strong>Address : </strong>E-28/B Emmanuel Complex, Kachery Road, Baleshwar</p>
<p><strong>Telephone : </strong>  <a href="tel:06782-262552">06782-262552</a>  , <a href="tel:09437062552">09437062552</a></p><p><strong>E-Mail : </strong><a href="mailto:tech_maji@rediffmail.com">tech_maji@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Unique Solution</h5>
<div class="card-body">
<p><strong>Address : </strong>Goilundi Main Road, Ganjam, Berhampur</p>
<p><strong>Telephone : </strong>  <a href="tel:0680-6450399">0680-6450399</a>  , <a href="tel:9437019193">9437019193</a> , <a href="tel:9437968567">9437968567</a></p><p><strong>E-Mail : </strong><a href="mailto:d_pattnaik@yahoo.com">d_pattnaik@yahoo.com</a></p><p></p></div>
                </div>
                       </div>
                                            <!--<div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Orbit Communication and Media</h5>
<div class="card-body">
<p><strong>Address : </strong>Sabat Tower,NH-6, Ainthapali Square,  Sambalpur, 768004</p>
<p><strong>Telephone : </strong>  <a href="tel:0663-2540379">0663-2540379</a> </p><p><strong>E-Mail : </strong><a href="mailto:orbitcom.net@gmail.com">orbitcom.net@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Jagannath Computer</h5>
<div class="card-body">
<p><strong>Address : </strong>Shop No-32, Infront of Kalinga Hotel, Kathlic Market Complex, Balasore- 756001</p>
<p><strong>Telephone : </strong>  <a href="tel:+91-9337614994">+91-9337614994</a> </p><p><strong>E-Mail : </strong><a href="mailto:jagannath.computer@yahoo.com">jagannath.computer@yahoo.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Annapurna Traders</h5>
<div class="card-body">
<p><strong>Address : </strong>High Court Road, Nimchouri, Cuttak, 753002</p>
<p><strong>Telephone : </strong>  <a href="tel:9337709401">9337709401</a> </p><p><strong>E-Mail : </strong><a href="mailto:sarojhaldar1962@gmail.com">sarojhaldar1962@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Swash Consulting Private Limited</h5>
<div class="card-body">
<p><strong>Address : </strong>2nd Floor, Plot No.B15, Arihant Plaza, Swash Lane, Sahid Nagar, Khordha, Bhubaneswar – 751007</p>
<p><strong>Telephone : </strong>  <a href="tel:9937020043">9937020043</a>  , <a href="tel:674-7112300">674-7112300</a></p><p><strong>E-Mail : </strong><a href="mailto:pritam@swashglobal.com">pritam@swashglobal.com</a></p><p></p></div>
                </div>
                       </div>-->
                                                                
                                                   
              </div>
            </div>
      </div>
      <div id="pondicherry">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Pondicherry</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Digital Power Systems</h5>
<div class="card-body">
<p><strong>Address : </strong>No.225, Thiruvalluvar Salai, (Opp.to Tamilnadu Hardware), Pondicherry – 605013</p>
<p><strong>Telephone : </strong>  <a href="tel:9841031426">9841031426</a>  , <a href="tel:7299927812">7299927812</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Showbhagya</h5>
<div class="card-body">
<p><strong>Address : </strong>No.5, 1st Cross Street,  Thirumudi Nagar, Pondicherry, 605001</p>
<p><strong>Telephone : </strong>  <a href="tel:0413-2241282">0413-2241282</a>  , <a href="tel:09443035598">09443035598</a></p><p><strong>E-Mail : </strong><a href="mailto:sowbhagyapondy@yahoo.co.in">sowbhagyapondy@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>RK infotech</h5>
<div class="card-body">
<p><strong>Address : </strong>51, Third Street, T.Nagar, Ramanathapuram, Coimabatore -641045</p>
<p><strong>Telephone : </strong>  <a href="tel:9443231485">9443231485</a> </p><p><strong>E-Mail : </strong><a href="mailto:tashiproserve@gmail.com">tashiproserve@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>
 <div id="punjab">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Punjab</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Document Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/W2bUmcRdJRj8Hgi66" target="_blank">B-XX, 1523, New Prem Nagar, PAU Road, Saggu Chowk, Ludhiana 141001</a></p>
<p><strong>Telephone : </strong>  <a href="tel:0161-3205126">0161-3205126</a>  , <a href="tel:9357793111/5">9357793111/5</a></p><p><strong>E-Mail : </strong><a href="mailto:dharminderkarwal@gmail.com">dharminderkarwal@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Star Copier</h5>
<div class="card-body">
<p><strong>Address : </strong>S/9-4156, Sunder Nagar,Pathankot Pathankot-145001</p>
<p><strong>Telephone : </strong>  <a href="tel:9357406508">9357406508</a>  , <a href="tel:9888606508">9888606508</a></p><p><strong>E-Mail : </strong><a href="mailto:rakeshcopycare@gmail.com">rakeshcopycare@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Friends Copy Care</h5>
<div class="card-body">
<p><strong>Address : </strong>SCO.279-280, 2nd Floor, Mohan Market, Dalhousie Road, Pathankot</p>
<p><strong>Telephone : </strong>  <a href="tel:0186-2231754">0186-2231754</a>  , <a href="tel:9257231754">9257231754</a> , <a href="tel:9357406508">9357406508</a></p><p><strong>E-Mail : </strong><a href="mailto:friendscopycare@yahoo.com">friendscopycare@yahoo.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Global Tech Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/RgB7nCjpcAEL49hB6" target="_blank" >Plot no C-2 ,Industrial Area , Phase-1 ,Sector 57 , Mohali – 160055 ( Punjab)</a></p>
<p><strong>Telephone : </strong>  <a href="tel:+91-9914010201">+91-9914010201</a> </p><p><strong>E-Mail : </strong><a href="mailto:gtech.solutions@ymail.com">gtech.solutions@ymail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Key Office Automation</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/9q9GnfP695Noe83CA" target="_blank">1st Floor, D- 278 Ranjit Avenue, Near Baba Isher Singh School, Amritsar</p>
<p><strong>Telephone : </strong>  <a href="tel:9888855540">9888855540</a>  , <a href="tel:9356008714">9356008714</a></p><p><strong>E-Mail : </strong><a href="mailto:keyofficeauto@yahoo.com">keyofficeauto@yahoo.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Xpert Office Automation</h5>
<div class="card-body">
<p><strong>Address : </strong>Street No.4, Near BM Jain School, Ferozpur Cantt., Ferozpur</p>
<p><strong>Telephone : </strong>  <a href="tel:9888017261">9888017261</a> </p><p><strong>E-Mail : </strong><a href="mailto:ravinderp851@gmail.com">ravinderp851@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Oliwin Office Automation</h5>
<div class="card-body">
<p><strong>Address : </strong>410/6, ist Floor Civil Lines, Near Hotel Kamal Place, Jalandhar City</p>
<p><strong>Telephone : </strong>  <a href="tel:0181-2225644">0181-2225644</a>  , <a href="tel:09815001546">09815001546</a></p><p><strong>E-Mail : </strong><a href="mailto:oliwincsa@gmail.com">oliwincsa@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Sagar Sales Corporation</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/Kyu1YaxY7xntp4MQ8" target="_blank">B-2/1203, Lehal Colony, Near Shiv Mandir, Patiala 147001</a></p>
<p><strong>Telephone : </strong>  <a href="tel:0175-2209096">0175-2209096</a>  , <a href="tel:9814460314">9814460314</a> , <a href="tel:9356053691">9356053691</a></p><p><strong>E-Mail : </strong><a href="mailto:ssc_105@yahoo.com">ssc_105@yahoo.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Super Care Services</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/RZ63owQWv6hJ1rSy9" target="_blank">S.C.O 8, Opposite Urang Cinema, Amrit Singh Road, Bhatinda – 151001</a></p>
<p><strong>Telephone : </strong>  <a href="tel:0164- 2254251">0164- 2254251</a>  , <a href="tel:9888144033">9888144033</a> , <a href="tel:9781999022">9781999022</a></p><p><strong>E-Mail : </strong><a href="mailto:supercare2001@gmail.com">supercare2001@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>
                                     <div id="rajasthan">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Rajasthan</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Ashoka Associates</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/XEX7kaNutde5m9zh8" target="_blank">4-E-158, Jai Narayan Vyas Colony, Bikaner</a></p>
<p><strong>Telephone : </strong>  <a href="tel:9414285397">9414285397</a> </p><p><strong>E-Mail : </strong><a href="mailto:ashokaassociates1@rediffmail.com">ashokaassociates1@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Ashoka Associates</h5>
<div class="card-body">
<p><strong>Address : </strong>Near Rishikul, Station Road, Churu</p>
<p><strong>Telephone : </strong>  <a href="tel:9414285397">9414285397</a> </p><p><strong>E-Mail : </strong><a href="mailto:ashokaassociates1@rediffmail.com">ashokaassociates1@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Deepak enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://www.google.com/search?q=Deepak+enteprises+Udiapur&oq=Deepak+enteprises+Udiapur+&aqs=chrome..69i57j0i22i30.15152j0j15&sourceid=chrome&ie=UTF-8#" target="_blank">Office No.- 270 1st Floor, Lodha Complex, Court Choraha, Udaipur – 313001</a></p>
<p><strong>Telephone : </strong>  <a href="tel:9413048238">9413048238</a>  , <a href="tel:9414148937">9414148937</a></p><p><strong>E-Mail : </strong><a href="mailto:deepakxerox.vaishnav542@gmail.com">deepakxerox.vaishnav542@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Ech El Bee Pixel 2 Paper</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/TuyHjKL2wTC2ZdTSA" target="_blank">299, Basement, Mandir Marg, Mahaveer Nagar-I, Tonk Road Jaipur 302018</a></p>
<p><strong>Telephone : </strong>  <a href="tel:0141-2554833">0141-2554833</a>  , <a href="tel:9828071634">9828071634</a></p><p><strong>E-Mail : </strong><a href="mailto:pramod@echelbee.com">pramod@echelbee.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Goyal Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong>Prabhu Complex, Opp. SBBJ Bank, Nangli Circle, Alwar</p>
<p><strong>Telephone : </strong>  <a href="tel:0144-2700122">0144-2700122</a>  , <a href="tel:9667180370">9667180370</a></p><p><strong>E-Mail : </strong><a href="mailto:goyalalwar3@gmail.com">goyalalwar3@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Indtech India</h5>
<div class="card-body">
<p><strong>Address : </strong>25, Jhalawar Road, Near Modern Petrol Pump, Kota 324007</p>
<p><strong>Telephone : </strong>  <a href="tel:0744-2360836">0744-2360836</a>  , <a href="tel:2360869">2360869</a> , <a href="tel:9414185630">9414185630</a></p><p><strong>E-Mail : </strong><a href="mailto:indtechindia@rediffmail.com">indtechindia@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Varun Enter prises</h5>
<div class="card-body">
<p><strong>Address : </strong>Shop No.1, Nevaji Brothers, Nanta Road, Kota – 324008</p>
<p><strong>Telephone : </strong>  <a href="tel:9358617100">9358617100</a> </p><p><strong>E-Mail : </strong><a href="mailto:ricohkota@gmail.com">ricohkota@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Reliable Point</h5>
<div class="card-body">
<p><strong>Address : </strong>100 ft road, Behind Nand Bhawan, Udaipur 313001</p>
<p><strong>Telephone : </strong>  <a href="tel:9828168471">9828168471</a>  , <a href="tel:9782186773">9782186773</a></p><p><strong>E-Mail : </strong><a href="mailto:ricoh.reliable@gmail.com">ricoh.reliable@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>R S Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong>G-2A , Paliwal Plaza, Ajmeri gate, Jaipur 302001</p>
<p><strong>Telephone : </strong>  <a href="tel:9828318198">9828318198</a>  , <a href="tel:0141-4059406">0141-4059406</a></p><p><strong>E-Mail : </strong><a href="mailto:rsenterprises1995@gmail.com">rsenterprises1995@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Shrishti Associates</h5>
<div class="card-body">
<p><strong>Address : </strong>67, Gopal Bari, Near Ajmer Road, Jaipur 302001</p>
<p><strong>Telephone : </strong>  <a href="tel:0141-2368133">0141-2368133</a>  , <a href="tel:0141-4018133">0141-4018133</a> , <a href="tel:9829058133">9829058133</a></p><p><strong>E-Mail : </strong><a href="mailto:shrishti.associates@gmail.com">shrishti.associates@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>The Scientific Suppliers</h5>
<div class="card-body">
<p><strong>Address : </strong>505, 5th B Road, Sardarpura, Jodhpur 342003 Rajasthan</p>
<p><strong>Telephone : </strong>  <a href="tel:0291-2430241">0291-2430241</a>  , <a href="tel:0291-5101711">0291-5101711</a> , <a href="tel:9829025566">9829025566</a></p><p><strong>E-Mail : </strong><a href="mailto:kotharicm_cm@rediffmail.com">kotharicm_cm@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Multitech Automation</h5>
<div class="card-body">
<p><strong>Address : </strong>552, 8th C Road, Behind Satsung Bhawan, Sardarpura, Jodhpur – 342001</p>
<p><strong>Telephone : </strong>  <a href="tel:9950225566">9950225566</a>  , <a href="tel:0291-2630240">0291-2630240</a></p><p><strong>E-Mail : </strong><a href="mailto:anoopkothari5566@gmail.com">anoopkothari5566@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Hari Om Trading Company</h5>
<div class="card-body">
<p><strong>Address : </strong>52, Birla School Road, Hari Nagar, Jodhpur – 342008</p>
<p><strong>Telephone : </strong>  <a href="tel:9461071760">9461071760</a>  , <a href="tel:9314374612">9314374612</a> , <a href="tel:9928920184">9928920184</a></p><p><strong>E-Mail : </strong><a href="mailto:hariomcardsjodhpur@gmail.com">hariomcardsjodhpur@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Deepak Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong>Shop No.- 128 Shree Ambaji textile Market, Behind Railway Station, Bhilwara – 311001</p>
<p><strong>Telephone : </strong>  <a href="tel:9413048238">9413048238</a>  , <a href="tel:9414148937">9414148937</a></p><p><strong>E-Mail : </strong><a href="mailto:deepakxerox.vaishnav542@gmail.com">deepakxerox.vaishnav542@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>

<div id="sikkim">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Sikkim</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Triotech</h5>
<div class="card-body">
<p><strong>Address : </strong>Gairi Gaon Tadong Gangtok SIKKIM Sikkim – 737102</p>
<p><strong>Telephone : </strong>  <a href="tel:9475242742">9475242742</a>  , <a href="tel:9832611348">9832611348</a></p><p><strong>E-Mail : </strong><a href="mailto:triotechretail@gmail.com">triotechretail@gmail.com</a> , <a href="mailto:triotech17@gmail.com">triotech17@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>

<div id="tamilnadu">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Tamil Nadu</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Branch Office Chennai</h5>
<div class="card-body">
<p><strong>Address : </strong>JK Tower, 1st Floor, ‘B’ Wing, No.28, Bazullah Road, T Nagar, Chennai – 600017.</p>
<p><strong>Telephone : </strong>  <a href="tel:(044) 42044125">(044) 42044125</a> </p><p><strong>E-Mail : </strong><a href="mailto:ril.info@minosha.in">ril.info@minosha.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Office Genie</h5>
<div class="card-body">
<p><strong>Address : </strong>Ground Floor,9-A, Dhanrajapuram Extension Kolathur,Chennai-600099</p>
<p><strong>Telephone : </strong>  <a href="tel:9952595400">9952595400</a>  , <a href="tel:044 26512100">044 26512100</a></p><p><strong>E-Mail : </strong><a href="mailto:admin@office-genie.in">admin@office-genie.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>SGS Electronics</h5>
<div class="card-body">
<p><strong>Address : </strong>3/20,Bagirathi Street,Srinvasa Avenue, R.A Puram Chennai-600028</p>
<p><strong>Telephone : </strong>  <a href="tel:044-42112200">044-42112200</a>  , <a href="tel:044-42112211">044-42112211</a></p><p><strong>E-Mail : </strong><a href="mailto:sgssales@gmail.com">sgssales@gmail.com</a> , <a href="mailto:sgssales@airtelmail.in">sgssales@airtelmail.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Bright Marketing Company</h5>
<div class="card-body">
<p><strong>Address : </strong>647-S, KR Complex, Mettupalayam Bus Stop, Near Kannan Hospital Triupur 641601 Tamil Nadu</p>
<p><strong>Telephone : </strong>  <a href="tel:0421-2483415">0421-2483415</a>  , <a href="tel:0421-2484077">0421-2484077</a> , <a href="tel:4331500">4331500</a>,  <a href="tel:9842270311">9842270311</a></p><p><strong>E-Mail : </strong><a href="mailto:bmcravi@bmcworld.net">bmcravi@bmcworld.net</a> , <a href="mailto:bmcravi@in.com">bmcravi@in.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>A R Marketing</h5>
<div class="card-body">
<p><strong>Address : </strong>No : 648, Dr. Radhakrishnan Road Tatabad Coimbatore – 641 012 Tamil Nadu</p>
<p><strong>Telephone : </strong>  <a href="tel:+91 98422 14562">+91 98422 14562</a>  , <a href="tel:96550 14562">96550 14562</a></p><p><strong>E-Mail : </strong><a href="mailto:arm.coimbatore@gmail.com">arm.coimbatore@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>R K Infotech</h5>
<div class="card-body">
<p><strong>Address : </strong>No : 51, 3rd Street T. Nagar, Ramanathapuram Coimbatore – 641 045 Tamil Nadu</p>
<p><strong>Telephone : </strong>  <a href="tel:+91 94432 31485">+91 94432 31485</a>  , <a href="tel:86672 59494">86672 59494</a></p><p><strong>E-Mail : </strong><a href="mailto:info@rkinfotech.net">info@rkinfotech.net</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Digital Power Systems</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/zVqrhGWKnDU65xTRA" target="_blank">J Block, New No. 47 (Old No. 144-A) 50 Feet Road MMDA Colony Arumbakkam, Chennai 600106</a></p>
<p><strong>Telephone : </strong>  <a href="tel:044-23633733">044-23633733</a>  , <a href="tel:09841031426">09841031426</a></p><p><strong>E-Mail : </strong><a href="mailto:jps_bala@yahoo.co.in">jps_bala@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Digital power systems</h5>
<div class="card-body">
<p><strong>Address : </strong>No:#3, Theradi St, Sai Lakshmi Nagar Opp to Jaya Hospital, Sriperumbudur Chennai 602105</p>
<p><strong>Telephone : </strong>  <a href="tel:044-27163262">044-27163262</a> </p><p><strong>E-Mail : </strong><a href="mailto:jps_bala@yahoo.co.in">jps_bala@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Elite Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong>J.B. Complex, 2nd Floor 35-B/B, Promenade Road, Cantonment Trichy 620001</p>
<p><strong>Telephone : </strong>  <a href="tel:0431-2400202">0431-2400202</a>  , <a href="tel:0431-2400018">0431-2400018</a> , <a href="tel:9944994321">9944994321</a></p><p><strong>E-Mail : </strong><a href="mailto:raghu@elitemail.in">raghu@elitemail.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Friends Computers</h5>
<div class="card-body">
<p><strong>Address : </strong>Akkama Plaza, 1331/A/131, Gr Floor, Opp Maatha Maalighai,  Tuticorin Express way road, VOC Nagar, KTC Nagar Tirunelveli – 627011</p>
<p><strong>Telephone : </strong>  <a href="tel:9976951198">9976951198</a> </p><p><strong>E-Mail : </strong><a href="mailto:fcricoh@yahoo.co.in">fcricoh@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Graphiitec Imaging Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong>No. 28/1, Ramakrishnapuram North, Opp to SITRA, Karur 639001</p>
<p><strong>Telephone : </strong>  <a href="tel:04324-234575">04324-234575</a> , <a href="tel:9585536587">9585536587</a>, <a href="tel:9894800171">9894800171</a> , <a href="tel:9585526587">9585526587</a></p>
<p><strong>E-Mail : </strong><a href="mailto:graphiitec.sales@gmail.com">graphiitec.sales@gmail.com</a></p><p></p></div>

                             </div>
                </div>
                       
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Graphiitec Imaging Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong>B6, Ground Floor, 1st Cross, West Extension, Thillainagar, Tiruchirappalli – 620 018</p>
<p><strong>Telephone : </strong>  <a href="tel:04324-234575">04324-234575</a> , <a href="tel:9585536587">9585536587</a>, <a href="tel:9894800171">9894800171</a> , <a href="tel:9585526587">9585526587</a></p>
  <p><strong>E-Mail : </strong><a href="mailto:graphiitec.sales@gmail.com">graphiitec.sales@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>In-Sync Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong>172/3, Ramalinga Road West, R.S.Puram, Coimbatore 641002</p>
<p><strong>E-Mail : </strong><a href="mailto:info@insyncsolutions.net">info@insyncsolutions.net</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>J.P. Marketing</h5>
<div class="card-body">
<p><strong>Address : </strong>No: 1/1A, Ponmeni Periyavar Street, S.S.Colony Madurai – 625 010</p>
<p><strong>Telephone : </strong>  <a href="tel:0452 – 2302052">0452 – 2302052</a>  , <a href="tel:9842120378">9842120378</a></p><p><strong>E-Mail : </strong><a href="mailto:julius2015@yahoo.co.in">julius2015@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Kosaaie Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong>No: 85C/5A/ Pudhur New Colony, Balu Street, S.S.Colony Madurai – 625 016</p>
<p><strong>Telephone : </strong>  <a href="tel:9176661324">9176661324</a> </p><p><strong>E-Mail : </strong><a href="mailto:kosaaieenterprisesmadurai@gmail.com">kosaaieenterprisesmadurai@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Tashi products &amp; Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong>New No 4, Poes Road 1st Street Teynampet Chennai – 600018</p>
<p><strong>Telephone : </strong>  <a href="tel:9940639951">9940639951</a> </p><p><strong>E-Mail : </strong><a href="mailto:tashiproserve@gmail.com">tashiproserve@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Karunambigai Info System and Services</h5>
<div class="card-body">
<p><strong>Address : </strong>No.12, Madurai Corner, Madurai – Thondi Road, Sivaganga 630561</p>
<p><strong>Telephone : </strong>  <a href="tel:7598401303">7598401303</a> </p><p><strong>E-Mail : </strong><a href="mailto:karunambigai.svga@gmail.com">karunambigai.svga@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>MM Office Automation</h5>
<div class="card-body">
<p><strong>Address : </strong>No.351, 1st Floor, CTO Colony, Rajaji Nagar Alagapuram, Salem 636004</p>
<p><strong>Telephone : </strong>  <a href="tel:0427-4043985">0427-4043985</a>  , <a href="tel:9364217985">9364217985</a></p><p><strong>E-Mail : </strong><a href="mailto:bsmvel@yahoo.com">bsmvel@yahoo.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Proton Digitech</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/ho2n6P1HUerknyiH9" target="_blank">Old No.52, New No.60, 4th St., Thillai Nagar, Korattur, Chennai – 600080</a></p>
<p><strong>Telephone : </strong>  <a href="tel:9444129547">9444129547</a> </p><p><strong>E-Mail : </strong><a href="mailto:protondigitech@outlook.com">protondigitech@outlook.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>S. K. Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong>39/85B Sri Ananda Ganapathy Illam, North Gate S S Colony, Madurai – 625 016</p>
<p><strong>Telephone : </strong>  <a href="tel:9842171482">9842171482</a>  , <a href="tel:0452 4355685">0452 4355685</a></p><p><strong>E-Mail : </strong><a href="mailto:skenterprisesmdu@gmail.com">skenterprisesmdu@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>TTV Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/cMNpybixeozp3Lba7" target="_blank">Plot No.76, Jagajothy Nagar, Alamelumangapuram, Vellore – 632009</a></p>
<p><strong>Telephone : </strong>  <a href="tel:9487543874">9487543874</a> </p><p><strong>E-Mail : </strong><a href="mailto:ttventerprise@gmail.com">ttventerprise@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>AR Copiers</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/vMBBXszGXb17XnjeA" target="_blank">No:12/29,Pachaiyappar Salai, Mogappair East, Chennai – 600037</a></p>
<p><strong>Telephone : </strong>  <a href="tel:9840872828">9840872828</a>  , <a href="tel:9500050736">9500050736</a></p><p><strong>E-Mail : </strong><a href="mailto:arcopiersolutions@gmail.com">arcopiersolutions@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Techne Online Systems Pvt Ltd</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/n82s7RC1AwMaLjPe6" target="_blank">No, 1, Post Office Street, Krishna Nagar Vellore 632001</a></p>
<p><strong>Telephone : </strong>  <a href="tel:9585556061">9585556061</a>  , <a href="tel:9585556062">9585556062</a> , <a href="tel:9585534505">9585534505</a>,  <a href="tel:0416-2224505">0416-2224505</a>, <a href="tel:0416-2226677">0416-2226677</a></p><p><strong>E-Mail : </strong><a href="mailto:office@techne-online.com">office@techne-online.com</a> , <a href="mailto:srikanth@vols.co.in">srikanth@vols.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>AS Technologies</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/gZdcDFZxsGXy7xAf9" target="_blank">G1, Queens Residency, 40, 1st main road, Ashok Brindavan Nagar Ayyapanthangal, Chennai 600056</a></p>
<p><strong>Telephone : </strong>  <a href="tel:9003027407">9003027407</a> </p><p><strong>E-Mail : </strong><a href="mailto:astechchennai@gmail.com">astechchennai@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>JP Digital Solution</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/FU7pFi4fUeRnLJH86" target="_blank">Door No.4, LUZ Ginza, Shanti Vihar Complex, No.140, Royapettah High road Mylapore, Chennai-600004</a></p>
<p><strong>Telephone : </strong>  <a href="tel:9003937001">9003937001</a>  , <a href="tel:9840770373">9840770373</a> , <a href="tel:044-48643030">044-48643030</a></p><p><strong>E-Mail : </strong><a href="mailto:kps@jpdigisol.com">kps@jpdigisol.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Aactive Digital Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong>No. 2/ 751-1,2nd Cross, MM Nagar, Mookandapalli, Sipcot Post, Hosur – 635126. Tamil Nadu</p>
<p><strong>Telephone : </strong>  <a href="tel:04344 – 275544">04344 – 275544</a>  , <a href="tel:9972377377">9972377377</a></p><p><strong>E-Mail : </strong><a href="mailto:aactivedigitalsolutions@gmail.com">aactivedigitalsolutions@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Jais Communications</h5>
<div class="card-body">
<p><strong>Address : </strong>No. 24, 3rd Street, Ganesh Nagar, Kolathur, Chennai – 600099. Tamil Nadu</p>
<p><strong>Telephone : </strong>  <a href="tel:9840533539">9840533539</a>  , <a href="tel:9444068100">9444068100</a></p><p><strong>E-Mail : </strong><a href="mailto:jais.ricoh@jaiscommunications.com">jais.ricoh@jaiscommunications.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>In-Sync Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong>B-70,17 th Cross Street Maharaj Nagar Tirunelveli – 627011</p>
<p><strong>Telephone : </strong>  <a href="tel:9894052262">9894052262</a> </p><p><strong>E-Mail : </strong><a href="mailto:pmc@insyncsolutions.net">pmc@insyncsolutions.net</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>

<div id="telangana">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Telangana</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Branch Office Hyderabad</h5>
<div class="card-body">
<p><strong>Address : </strong>Unit no. 401, Naik Vijayasri Nivas, No. 1-11-255, Begumpet Road No 1, Beside Begumpet Airport, SP Road, Hyderabad, Telangana- 500016</p>
<p><strong>Telephone : </strong>  <a href="tel:040 – 4476 3444">040 – 4476 3444</a> </p><p><strong>E-Mail : </strong><a href="mailto:ril.info@minosha.in">ril.info@minosha.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Cyber Communications</h5>
<div class="card-body">
<p><strong>Address : </strong>Opposite Reliance Super Market, Siddhartha Nagar, Sangareddy-502001</p>
<p><strong>Telephone : </strong>  <a href="tel:9849362262">9849362262</a>  , <a href="tel:040 66412520">040 66412520</a> , <a href="tel:040 66412521">040 66412521</a></p><p><strong>E-Mail : </strong><a href="mailto:feroz@cybercommunications.in">feroz@cybercommunications.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Cyber Communications</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/CcPFbLqTYGjuHo1j7" target ="_blank">10-3-311/3/2, Street No 2, Castle Hills, Besides NMDC Buliding, Masab Tank, Hyderabad – 500 028.</a></p>
<p><strong>Telephone : </strong>  <a href="tel:98493 62262">98493 62262</a>  , <a href="tel:99484 53926">99484 53926</a></p><p><strong>E-Mail : </strong><a href="mailto:feroz@cybercommunications.in">feroz@cybercommunications.in</a> , <a href="mailto:sales@cybercommunications.in">sales@cybercommunications.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>BigHub Solutions Pvt Ltd</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/p2tknKbFw2w1hBN77" target="_blank">BigHub Solutions Pvt. Ltd, Plot No: 26/A, 1st Floor, Durga Vihar Colony, Gunrock Avenue, Trimulgherry, Secunderabad – 500 015.</a></p>
<p><strong>Telephone : </strong>  <a href="tel:040 – 27798955">040 – 27798955</a>  , <a href="tel:040 – 40079754">040 – 40079754</a> , <a href="tel:7997996403">7997996403</a>,  <a href="tel:7997996400">7997996400</a></p><p><strong>E-Mail : </strong><a href="mailto:pradeep@bighub-solutions.com">pradeep@bighub-solutions.com</a> , <a href="mailto:sales@bighub-solutions.com">sales@bighub-solutions.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Sanaaree Computers</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/zmGVpPVXXPJsKMJ7A" target="_blank">101, 3-6-369/1,SANATANA ECSTASY, STREET NO:1,HIMAYATHNAGAR, HYDERABAD- 500 029.</a></p>
<p><strong>Telephone : </strong>  <a href="tel:98490 01655 040">98490 01655 040</a>  , <a href="tel:27650083">27650083</a></p><p><strong>E-Mail : </strong><a href="mailto:hara@sanaaree.com">hara@sanaaree.com</a> , <a href="mailto:sanaaree@gmail.com">sanaaree@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Online Automations</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/MGpmkegikjPKskvc7" target="_blank">1-7-1423, 3rd Floor , SVA Plaza Above Corporation Bank, Main Road, Balasamudram, Hanamkonda Warangal – 506001</a></p>
<p><strong>Telephone : </strong>  <a href="tel:0870-6690159">0870-6690159</a>  , <a href="tel:0870-6599999">0870-6599999</a> , <a href="tel:0870-6693094">0870-6693094</a>,  <a href="tel:9246890059">9246890059</a></p><p><strong>E-Mail : </strong><a href="mailto:alrtele@gmail.com">alrtele@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Sanaaree Computers</h5>
<div class="card-body">
<p><strong>Address : </strong>101, 3-6-369/1, Sanatana Ecstasy,Street no.1,Himayath Nagar Hyderabad-500029</p>
<p><strong>Telephone : </strong>  <a href="tel:9849001655">9849001655</a>  , <a href="tel:04027634186">04027634186</a></p><p><strong>E-Mail : </strong><a href="mailto:hara@sanaaree.com">hara@sanaaree.com</a> , <a href="mailto:sanaaree@gmail.com">sanaaree@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>BigHub Solutions Private Limited</h5>
<div class="card-body">
<p><strong>Address : </strong>Durga Vihar Colony,26/Ace,Tirmulgherry Medchal-Malkajgiri Secunderabad-500015</p>
<p><strong>Telephone : </strong>  <a href="tel:9010909991">9010909991</a>  , <a href="tel:7997996403">7997996403</a></p><p><strong>E-Mail : </strong><a href="mailto:pradeep@bighub-solutions.com">pradeep@bighub-solutions.com</a> , <a href="mailto:sales@bighub-solutions.com">sales@bighub-solutions.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>SVK Office Automations</h5>
<div class="card-body">
<p><strong>Address : </strong>Bhagi Reddy Complex, Plot No. 1, 1st Floor, Opp. Foot Ball Ground, Trimulgherry, Secundrabad 15</p>
<p><strong>Telephone : </strong>  <a href="tel:040-27797355">040-27797355</a>  , <a href="tel:040-27797366">040-27797366</a> , <a href="tel:99891-36333">99891-36333</a></p><p><strong>E-Mail : </strong><a href="mailto:SVK_officeautomations@yahoo.co.in">SVK_officeautomations@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Select Engineering &amp; Systems</h5>
<div class="card-body">
<p><strong>Address : </strong>Plot No#22, “Select House”, Nagarjuna Hills, Panjagutta, Hyderabad – 500084</p>
<p><strong>Telephone : </strong>  <a href="tel:040-44484448">040-44484448</a> </p><p><strong>E-Mail : </strong><a href="mailto:ramesh@selectengineering.co.in">ramesh@selectengineering.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Chaaya Photo Services</h5>
<div class="card-body">
<p><strong>Address : </strong>Plot No 17/B, Vijay Nagar Colony Picket, Secunderabad – 500009</p>
<p><strong>Telephone : </strong>  <a href="tel:9315846292">9315846292</a>  , <a href="tel:7093010162">7093010162</a></p><p><strong>E-Mail : </strong><a href="mailto:sales.chaayaphotoservices@gmail.com">sales.chaayaphotoservices@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Chaaya Photo Services – Warangal</h5>
<div class="card-body">
<p><strong>Address : </strong>H.No.8/7/179, Head Post Office, Station Road, Warangal 506002</p>
<p><strong>Telephone : </strong>  <a href="tel:93158 46292">93158 46292</a>  , <a href="tel:7093010162">7093010162</a></p><p><strong>E-Mail : </strong><a href="mailto:sales.chaayaphotoservices@gmail.com">sales.chaayaphotoservices@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Tejdeep Infotech</h5>
<div class="card-body">
<p><strong>Address : </strong>8-43/8J/26/17/1,Plot no.36 , North Rajashekar Colony, North Balaji Hills, Boduppal, Medchal-Malkajgiri -500092</p>
<p><strong>Telephone : </strong>  <a href="tel:8008002989">8008002989</a> </p><p><strong>E-Mail : </strong><a href="mailto:tejdeepinfotech@gmail.com">tejdeepinfotech@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>

<div id="tripura">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Tripura</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5> Automation India</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://maps.app.goo.gl/epQ3VqLud3fp2vLJ9" target="_blank">28, Akhaura Road Orient Chowmuni Agartala 799001</a></p>
<p><strong>Telephone : </strong>  <a href="tel:0381-2225634">0381-2225634</a>  , <a href="tel:9436124475">9436124475</a></p><p><strong>E-Mail : </strong><a href="mailto:bhattacharya_manohar@rediffmail.com">bhattacharya_manohar@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>

<div id="uttarpradesh">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Uttar Pradesh</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>ACME Office Solutions Pvt Ltd</h5>
<div class="card-body">
<p><strong>Address : </strong>E – 162, Ground Floor, Sector – 63, Noida 201301</p>
<p><strong>Telephone : </strong>  <a href="tel:0120-4352848">0120-4352848</a>  , <a href="tel:0120-4272222">0120-4272222</a> , <a href="tel:9810390274">9810390274</a></p><p><strong>E-Mail : </strong><a href="mailto:acmenoida@gmail.com">acmenoida@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Dev Agencies</h5>
<div class="card-body">
<p><strong>Address : </strong>103, Sadar Bazar, Jhansi</p>
<p><strong>Telephone : </strong>  <a href="tel:0517-2470018">0517-2470018</a>  , <a href="tel:9415067673">9415067673</a></p><p><strong>E-Mail : </strong><a href="mailto:himanshu23973@rediffmail.com">himanshu23973@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Mannat Infotech Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong>29-30, Amreek Vihar Colony, Shivpuri Road, Sipri Bazar, Jhansi 284003</p>
<p><strong>Telephone : </strong>  <a href="tel:6307675349">6307675349</a>  , <a href="tel:9452994872">9452994872</a></p><p><strong>E-Mail : </strong><a href="mailto:mannatinfotechsolution@gmail.com">mannatinfotechsolution@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Xerox Infosystems</h5>
<div class="card-body">
<p><strong>Address : </strong>2/18, Awas Vikas, Budhi Vihar Near LIC office, Moradabad 244001</p>
<p><strong>Telephone : </strong>  <a href="tel:901264333">901264333</a>  , <a href="tel:9997140024">9997140024</a></p><p><strong>E-Mail : </strong><a href="mailto:xeroxinfosystem@gmail.com">xeroxinfosystem@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>G.M. Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong>1st Floor, Inderlok Cinema Compound, Laxman Das Plaza,Vijay Chowk, Gorakpur 237001 Uttar Pradesh</p>
<p><strong>Telephone : </strong>  <a href="tel:9415210930 ">9415210930 </a>  , <a href="tel:9918903010">9918903010</a></p><p><strong>E-Mail : </strong><a href="mailto:gmenterprises_gkp@rediffmail.com">gmenterprises_gkp@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>HINDUSTAN ELECTRONIC CORPN</h5>
<div class="card-body">
<p><strong>Address : </strong>172 P.L. SHARMA ROAD, BEHIND SAGAR PLAZA, NEAR KUTCHERY PUL, MEERUT CITY. 250002</p>
<p><strong>Telephone : </strong>  <a href="tel:0121-4022205">0121-4022205</a>  , <a href="tel:9897025202">9897025202</a> , <a href="tel:9897204231">9897204231</a></p><p><strong>E-Mail : </strong><a href="mailto:guptasaurabh_hec@yahoo.co.in">guptasaurabh_hec@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Paramount Agencies</h5>
<div class="card-body">
<p><strong>Address : </strong>F1,F2 Mirza Tower Nawal Kishore Road Lucknow 226001</p>
<p><strong>Telephone : </strong>  <a href="tel:9935525919">9935525919</a> </p><p><strong>E-Mail : </strong><a href="mailto:agencies.paramount@gmail.com">agencies.paramount@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Prime Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong>13/484,Sri Prayag Complex, Rekabganj Faizabad 224001</p>
<p><strong>Telephone : </strong>  <a href="tel:9919014751">9919014751</a> </p><p><strong>E-Mail : </strong><a href="mailto:hitechfzd@yahoo.co.in">hitechfzd@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Ranial Appliances</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://goo.gl/maps/qbjZHwGBwEArxmuL9" target="_blank">G7, Pushpak Apartment 14/18, Elgin Road, Allahabad (U.P) 211001</a></p>
<p><strong>Telephone : </strong>  <a href="tel:0532-2408368">0532-2408368</a>  , <a href="tel:9839051190">9839051190</a> , <a href="tel:9889198324">9889198324</a></p><p><strong>E-Mail : </strong><a href="mailto:ranialappliances@gmail.com,">ranialappliances@gmail.com,</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>MS Star Computers Private Limited</h5>
<div class="card-body">
<p><strong>Address : </strong>23 D/4F, Ganga Nagar Phaphamau, Allahabad (U.P) 211013</p>
<p><strong>Telephone : </strong>  <a href="tel:8098043899">8098043899</a>  , <a href="tel:8368727989">8368727989</a></p><p><strong>E-Mail : </strong><a href="mailto:hr@msstarcomputers.com">hr@msstarcomputers.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Reliable Reprographic</h5>
<div class="card-body">
<p><strong>Address : </strong>8, Subhash Nagar (Opposite Dr. V.K. Handa Clinic) Ambala Road, Saharanpur 247001</p>
<p><strong>Telephone : </strong>  <a href="tel:0132-2648801">0132-2648801</a>  , <a href="tel:9760021887">9760021887</a></p><p><strong>E-Mail : </strong><a href="mailto:reliablereprographics@gmail.com">reliablereprographics@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>S.K.D Commercial Company</h5>
<div class="card-body">
<p><strong>Address : </strong>24-A/1, Minto Road, (Behind Boys High School ) Allahabad 211001</p>
<p><strong>Telephone : </strong>  <a href="tel:9415216322">9415216322</a> </p><p><strong>E-Mail : </strong><a href="mailto:skdco_alld@rediffmail.com">skdco_alld@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>SEMINGTON IN-CORPORATION</h5>
<div class="card-body">
<p><strong>Address : </strong>21, Kasturba Market, Obra-Sonebhadra 231219</p>
<p><strong>Telephone : </strong>  <a href="tel:05445-262581">05445-262581</a>  , <a href="tel:9450317028">9450317028</a></p><p><strong>E-Mail : </strong><a href="mailto:amitveru7@rediffmail.com">amitveru7@rediffmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Shikher Digitals</h5>
<div class="card-body">
<p><strong>Address : </strong>Shop No.8, Second Floor, U B Complex, Civil Lines, Bareilly 243001</p>
<p><strong>Telephone : </strong>  <a href="tel:0581-2510191">0581-2510191</a>  , <a href="tel:0581-2430715">0581-2430715</a> , <a href="tel:9412292180">9412292180</a></p><p><strong>E-Mail : </strong><a href="mailto:suresh_upreti@indiatimes.com">suresh_upreti@indiatimes.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Shreem Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong>136/7, Durvijayganj Lucknow</p>
<p><strong>Telephone : </strong>  <a href="tel:9415118413">9415118413</a>  , <a href="tel:9919801406">9919801406</a> , <a href="tel:05226563859">05226563859</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Shri Shyam Corporation</h5>
<div class="card-body">
<p><strong>Address : </strong>4E, 1st Floor, Pragati Kendra, Kapoorthala, Aliganj, Lucknow 226024</p>
<p><strong>Telephone : </strong>  <a href="tel:9415088605">9415088605</a> </p><p><strong>E-Mail : </strong><a href="mailto:ag.deekay@gmail.com">ag.deekay@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Sicuro Infosystem Pvt Ltd</h5>
<div class="card-body">
<p><strong>Address : </strong>208-B, Nehru Nagar, Agra 282002</p>
<p><strong>Telephone : </strong>  <a href="tel:0562-4000823">0562-4000823</a>  , <a href="tel:9837062624">9837062624</a></p><p><strong>E-Mail : </strong><a href="mailto:sales@sicuro.in">sales@sicuro.in</a> , <a href="mailto:mcsharma@sicuro.in">mcsharma@sicuro.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Varanasi Info System</h5>
<div class="card-body">
<p><strong>Address : </strong>Plot No. 29, Raghunath Nagar, Mahmoorganj, Varanasi 221010</p>
<p><strong>Telephone : </strong>  <a href="tel:0542-2361128">0542-2361128</a>  , <a href="tel:9839167564">9839167564</a></p><p><strong>E-Mail : </strong><a href="mailto:vis_vns@hotmail.com">vis_vns@hotmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Xerox World</h5>
<div class="card-body">
<p><strong>Address : </strong>Shop No.20,1st Floor, Sita Kiran Plaza, Opp. Old Roadways, Bareilly 243001</p>
<p><strong>Telephone : </strong>  <a href="tel:9897293126">9897293126</a>  , <a href="tel:9897768672">9897768672</a></p><p><strong>E-Mail : </strong><a href="mailto:xeroxworld_bly@yahoo.co.in">xeroxworld_bly@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>S.M Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong>114/ 123, Chota Lakhanpur Kanpur, UP – 208024.</p>
<p><strong>Telephone : </strong>  <a href="tel:969598905">969598905</a>  , <a href="tel:6394542853">6394542853</a></p><p><strong>E-Mail : </strong><a href="mailto:photocopymachinekanpur@gmail.com">photocopymachinekanpur@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Rudratech Inc.</h5>
<div class="card-body">
<p><strong>Address : </strong>3/41,Vikas Nagar, Lucknow – 226022</p>
<p><strong>Telephone : </strong>  <a href="tel:9807777780">9807777780</a>  , <a href="tel:9140358099">9140358099</a></p><p><strong>E-Mail : </strong><a href="mailto:rudratechin@gmail.com">rudratechin@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Techcare Office Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong>13/407, IndiraNagar Lucknow – 226015</p>
<p><strong>Telephone : </strong>  <a href="tel:0522-2356363">0522-2356363</a>  , <a href="tel:09129811115">09129811115</a></p><p><strong>E-Mail : </strong><a href="mailto:Techcareofficesolutions@gmail.com">Techcareofficesolutions@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>MS Star Computers Pvt Ltd</h5>
<div class="card-body">
<p><strong>Address : </strong>23D/4F, Ganga Nagar, Phaphamau, Prayagraj – 211013</p>
<p><strong>Telephone : </strong>  <a href="tel:8368727989">8368727989</a>  , <a href="tel:9629021190">9629021190</a> , <a href="tel:8098043899">8098043899</a></p><p><strong>E-Mail : </strong><a href="mailto:vivek@msstarcomputers.com">vivek@msstarcomputers.com</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>
<div id="uttarakhand">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">Uttarakhand</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Adorn System</h5>
<div class="card-body">
<p><strong>Address : </strong>Near Water Tank, Malli-Bamori, Halwani (Nainital)</p>
<p><strong>Telephone : </strong>  <a href="tel:9412130551">9412130551</a>  , <a href="tel:9456781917">9456781917</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Kritika Computers</h5>
<div class="card-body">
<p><strong>Address : </strong>Archies Shopping Complex OPP. Sitapur Eye Hospital Road, Nainital, Halwani (Nainital)</p>
<p><strong>Telephone : </strong>  <a href="tel:05946-221708">05946-221708</a>  , <a href="tel:05946-283298">05946-283298</a> , <a href="tel:05946-310548">05946-310548</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Reliable Reprographic</h5>
<div class="card-body">
<p><strong>Address : </strong>1st Floor, Rajender nagar, Street No. 7 291/272, Kaulagarh Road, Opp. Pipleswar Mahdev Mandir, Dehradun 248001</p>
<p><strong>Telephone : </strong>  <a href="tel:0135-2754886">0135-2754886</a>  , <a href="tel:0135-2754887">0135-2754887</a> , <a href="tel:9760021887">9760021887</a></p><p><strong>E-Mail : </strong><a href="mailto:reliablereprographics@gmail.com">reliablereprographics@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Ideal Jobs Enterprises</h5>
<div class="card-body">
<p><strong>Address : </strong>RICOH PARTNER.ROORKEE – HARIDWAR. SL14 Shivlok Haridwar Uttarakhand</p>
<p><strong>Telephone : </strong>  <a href="tel:8400078674">8400078674</a>  , <a href="tel:8630909190">8630909190</a></p><p><strong>E-Mail : </strong><a href="mailto:idealjobs.ent@gmail.com">idealjobs.ent@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                                                
                                                   
              </div>
            </div>
      </div>
<div id="westbengal">
                         <div class="col-md-12" style="padding-top: 13px;">
                <h2 class="name-href c_heading mt-5">West Bengal</h2>
                <div class="row gy-4">
           
                                                            
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Branch Office Kolkata</h5>
<div class="card-body">
<p><strong>Address : </strong>Salt Lake Electronics Complex, Plot : A1/1&amp;2, Block – GP, Sector- V, Kolkata – 700 091</p>
<p><strong>Telephone : </strong>  <a href="tel:1800-103-0066">1800-103-0066</a> </p><p><strong>E-Mail : </strong><a href="mailto:rilinfo@minosha.in">rilinfo@minosha.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Fusion Automations</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://www.google.com/maps/place/Fusion+Automations/@22.6193135,88.3955599,15z/data=!4m6!3m5!1s0x39f89df5e3e45269:0x75f9b0c08b1fcafb!8m2!3d22.6193135!4d88.3955599!16s%2Fg%2F11h2hjm1tj" target="_blank">83/30A, 1 No. Mallick Colony Dumdum Road Kolkata-700074</a></p>
<p><strong>Telephone : </strong>  <a href="tel:6290008982">6290008982</a>  , <a href="tel:8240146564">8240146564</a></p><p><strong>E-Mail : </strong><a href="mailto:fusionautomations18@gmail.com">fusionautomations18@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <!--<div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Shree Balaji Coppis Renovators</h5>
<div class="card-body">
<p><strong>Address : </strong>152/6, Salkia School Road, Salkia,Howrah-711101</p>
<p><strong>Telephone : </strong>  <a href="tel:9831244449">9831244449</a>  , <a href="tel:9831548830">9831548830</a></p><p><strong>E-Mail : </strong><a href="mailto:sbcr2006@yahoo.com">sbcr2006@yahoo.com</a></p><p></p></div>
                </div>
                       </div>-->
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Ascent Pro Solutions</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://www.google.com/maps/place/Ascent+Pro+Solutions/@22.4843315,88.3473411,15z/data=!4m6!3m5!1s0x3a02717860fc2837:0x9a31dfcb893b31e8!8m2!3d22.4843315!4d88.3473411!16s%2Fg%2F11qqvp4cxx" target="_blank">3/2Q,  Sreenath Mukherjee Lane, Kolkata-700030</a></p>
<p><strong>Telephone : </strong>  <a href="tel:9654996301">9654996301</a>  , <a href="tel:9748744239">9748744239</a></p><p><strong>E-Mail : </strong><a href="mailto:ascentprosolutions@gmail.com">ascentprosolutions@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Global Automation</h5>
<div class="card-body">
<p><strong>Address : </strong>Ground Floor, C/O Panchami Bala Parua, P.O. Purba Midnapore, West Bengal</p>
<p><strong>Telephone : </strong>  <a href="tel:9434128631">9434128631</a> </p><p><strong>E-Mail : </strong><a href="mailto:maitysamresh@yahoo.com">maitysamresh@yahoo.com</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Kaizen Mercantiles Private Limited</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://www.google.com/maps/dir//Siliguri+Industrial+Estate,+Shed+No.31,+2nd+mile,+Sevoke+Rd,+Siliguri,+West+Bengal+734001/@26.7343877,88.3645115,12z/data=!4m8!4m7!1m0!1m5!1m1!1s0x39e44143e268a983:0xc2997fb91f1573f7!2m2!1d88.4345515!2d26.7343994" target="_blank">34 Sarat Bose Road, Hakim Para, Siliguri 734401</a></p>
<p><strong>Telephone : </strong>  <a href="tel:0353-2525818">0353-2525818</a> </p><p><strong>E-Mail : </strong><a href="mailto:Kaizen_mercantiles@yahoo.co.in">Kaizen_mercantiles@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <!--<div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Ethereal</h5>
<div class="card-body">
<p><strong>Address : </strong>46/6, Babulbona Road, 1st Floor, Berhampore, Murshidabad 742101</p>
<p><strong>Telephone : </strong>  <a href="tel:03482-64515897">03482-64515897</a>  , <a href="tel:9007474444">9007474444</a></p><p><strong>E-Mail : </strong><a href="mailto:admin@ethereal-infocom.in">admin@ethereal-infocom.in</a></p><p></p></div>
                </div>
                       </div>-->
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Modern Automation</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://www.google.com/maps/place/Modern+Automation/@23.5370986,87.2944514,15z/data=!4m6!3m5!1s0x39f7721b25da4b8d:0x939769500e0494c4!8m2!3d23.5370986!4d87.2944514!16s%2Fg%2F11dflqnqzb" target="_blank">Head Office : Benachity, Ghosh Market, Durgapur 713213. Branch Office : 1/17, Suniti Chatterjee Path, City Centre, Durgapur 713216</a></p>
<p><strong>Telephone : </strong>  <a href="tel:9434358713">9434358713</a>  , <a href="tel:0343-2543476">0343-2543476</a> , <a href="tel:0343-2573727">0343-2573727</a></p><p><strong>E-Mail : </strong><a href="mailto:dgp_amodern@yahoo.com">dgp_amodern@yahoo.com</a></p><p></p></div>
                </div>
                       </div>
                                           <!-- <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Prime Infotech</h5>
<div class="card-body">
<p><strong>Address : </strong>Ashok Mahanti Sarani Ghoradhara, Jhargram (Near Railway Gate) West Midnapore 721507</p>
<p><strong>Telephone : </strong>  <a href="tel:9748421249">9748421249</a> </p><p><strong>E-Mail : </strong><a href="mailto:prime1.infotech@gmail.com">prime1.infotech@gmail.com</a></p><p></p></div>
                </div>
                       </div>-->
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Techno Assistance</h5>
<div class="card-body">
<p><strong>Address : </strong><a href="https://www.google.com/maps/place/Techno+Assistance/@26.7161564,88.4266138,15z/data=!4m6!3m5!1s0x39e4416cba8898dd:0x1ff14fc8e378ee4d!8m2!3d26.7161564!4d88.4266138!16s%2Fg%2F11c1qb_4z4" target="_blank">1st Floor, Ghosh Brothers Building, Rishi Aurobinda Road, Bidhan Market, Siliguri 734001</a></p>
<p><strong>Telephone : </strong>  <a href="tel:0353-6450249">0353-6450249</a> </p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5> U B Infotech</h5>
<div class="card-body">
<p><strong>Address : </strong>76, B.B.Ganguly Street, Basement – Sadhana Press Premises, Kolkata 700012</p>
<p><strong>Telephone : </strong>  <a href="tel:033-22120537">033-22120537</a> </p><p><strong>E-Mail : </strong><a href="mailto:ubinfotech2000@yahoo.co.in">ubinfotech2000@yahoo.co.in</a></p><p></p></div>
                </div>
                       </div>
                                            <div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5> Prime Infotech</h5>
<div class="card-body">
<p><strong>Address : </strong>Ashok Mahanti Sarani, Ghoradhara (Near Rail gate), Jhargram,  PIN: 721507</p>
<p><strong>Telephone : </strong>  <a href="tel:+91-9748421249">+91-9748421249</a> </p><p><strong>E-Mail : </strong><a href="mailto:prime1.infotech@gmail.com">prime1.infotech@gmail.com</a></p><p></p></div>
                </div>
                       </div>
                                            <!--<div data-attribute="" class="col-md-4">
                                                   <div class="card location-card">
                  <h5>Swastik Systems</h5>
<div class="card-body">
<p><strong>Address : </strong>A89, Canal South Road, Metro Politan CHS Ltd., Kolkata – 700105</p>
<p><strong>Telephone : </strong>  <a href="tel:9680650851">9680650851</a>  , <a href="tel:8638566575">8638566575</a></p><p><strong>E-Mail : </strong><a href="mailto:atul.jain@swastiksystems.in">atul.jain@swastiksystems.in</a></p><p></p></div>
                </div>
                       </div>-->
                                                                
                                                   
              </div>
            </div>
      </div>

</div>
</section>
<script type='text/javascript'>  
 //<![CDATA[  
 $(document).ready(function() {  
  $('img').each(function(){  
   var $img = $(this);  
   var filename = $img.attr('src')  
   $img.attr('title', filename.substring((filename.lastIndexOf('/'))+1, filename.lastIndexOf('.')));  
   $img.attr('alt', filename.substring((filename.lastIndexOf('/'))+1, filename.lastIndexOf('.')));  
  });  
 });  
 //]]>  
 </script>
<?php get_footer(); ?>