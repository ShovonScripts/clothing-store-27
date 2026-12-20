<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'about',
                'title' => 'About Us',
                'body' => '<p>Welcome to R M Fashion House, your destination for quality men\'s fashion in Bangladesh.</p><p>We believe every man deserves to look his best without breaking the bank. Our curated collection brings together the latest trends and timeless classics, all carefully selected for quality, comfort, and style.</p><p>From crisp formal shirts to comfortable t-shirts, from traditional panjabis to modern jeans - we have something for every occasion.</p><p>Shop with confidence knowing every order is personally approved and every delivery is tracked to your door.</p>',
                'is_active' => true,
                'meta_title' => 'About R M Fashion House',
                'meta_description' => 'Learn about R M Fashion House - Quality men\'s fashion store in Bangladesh',
            ],
            [
                'slug' => 'contact',
                'title' => 'Contact Us',
                'body' => '<p>Have questions? We\'d love to hear from you.</p><p><strong>Phone:</strong> <a href="tel:+8801713993667">+880 1713-993667</a><br><strong>Email:</strong> <a href="mailto:shop@rmfashionhouse.com">shop@rmfashionhouse.com</a><br><strong>Website:</strong> <a href="https://rmfashionhouse.com/" target="_blank" rel="noopener noreferrer">Visit our website</a><br><strong>WhatsApp:</strong> <a href="https://wa.me/8801713993667" target="_blank" rel="noopener noreferrer">Chat on WhatsApp</a></p><p><strong>Address:</strong><br>Opposite Pother Bazar Clinic<br>Dighalia Road, Pother Bazar<br>Upazila: Dighalia, District: Khulna-9220</p><p>Business Hours: Saturday - Thursday, 9:00 AM - 6:00 PM</p>',
                'is_active' => true,
                'meta_title' => 'Contact R M Fashion House',
                'meta_description' => 'Contact R M Fashion House for men\'s fashion inquiries',
            ],
            [
                'slug' => 'delivery-info',
                'title' => 'Delivery Information',
                'body' => '<h3>Delivery Zones & Charges</h3><p><strong>Inside Dhaka:</strong> ৳70 (1-2 business days)</p><p><strong>Inside Khulna:</strong> ৳70 (1-2 business days)</p><p><strong>Outside Dhaka:</strong> ৳130 (2-5 business days)</p><h3>Free Delivery</h3><p>Free delivery threshold can be configured from admin settings.</p><h3>Courier Partners</h3><p>We work with trusted courier services including Steadfast, Pathao, RedX, and Paperfly.</p><h3>Cash on Delivery</h3><p>Pay when you receive your order. Available everywhere we deliver.</p>',
                'is_active' => true,
                'meta_title' => 'Delivery Information - R M Fashion House',
                'meta_description' => 'Delivery charges, zones, and courier information for R M Fashion House',
            ],
            [
                'slug' => 'return-exchange',
                'title' => 'Returns & Exchanges',
                'body' => '<h3>3-Day Exchange Policy</h3><p>We offer a 3-day exchange for size issues. The item must be unworn, unwashed, and with original tags attached.</p><h3>How to Exchange</h3><ol><li>Contact us via WhatsApp or phone within 3 days of delivery</li><li>Provide your order number and the size you need</li><li>Our courier will pick up the item and deliver the replacement</li></ol><h3>Returns</h3><p>Full returns are accepted for defective items only. Contact us within 24 hours with photos.</p><h3>Non-Returnable Items</h3><p>Innerwear, accessories, and sale items cannot be returned or exchanged.</p>',
                'is_active' => true,
                'meta_title' => 'Returns & Exchanges - R M Fashion House',
                'meta_description' => 'Return and exchange policy for R M Fashion House',
            ],
            [
                'slug' => 'privacy-policy',
                'title' => 'Privacy Policy',
                'body' => '<p>Your privacy is important to us. This policy explains how we collect, use, and protect your personal information.</p><h3>Information We Collect</h3><ul><li>Name, phone number, address for order processing</li><li>Email (optional) for order updates</li><li>Payment details (bKash TrxID) for verification</li></ul><h3>How We Use Your Information</h3><ul><li>Process and deliver your orders</li><li>Send order updates via SMS/WhatsApp</li><li>Verify bKash payments</li><li>Improve our services</li></ul><h3>Data Protection</h3><p>We never sell your data. All information is stored securely and used only for order fulfillment.</p>',
                'is_active' => true,
                'meta_title' => 'Privacy Policy - R M Fashion House',
                'meta_description' => 'Privacy policy for R M Fashion House men\'s fashion store',
            ],
            [
                'slug' => 'terms',
                'title' => 'Terms of Service',
                'body' => '<p>By placing an order on R M Fashion House, you agree to these terms.</p><h3>Ordering</h3><p>All orders are subject to admin approval. We reserve the right to reject any order.</p><h3>Pricing</h3><p>Prices are in BDT (৳) and include VAT where applicable. Prices may change without notice.</p><h3>Payments</h3><p>Cash on Delivery: Pay upon delivery.<br>bKash Send Money: Send to our number, then enter TrxID for verification. Orders await admin verification.</p><h3>Delivery</h3><p>Delivery times are estimates. We are not liable for courier delays.</p><h3>Disputes</h3><p>Any disputes will be resolved under Bangladesh law.</p>',
                'is_active' => true,
                'meta_title' => 'Terms of Service - R M Fashion House',
                'meta_description' => 'Terms and conditions for R M Fashion House',
            ],
            [
                'slug' => 'size-guide',
                'title' => 'Size Guide',
                'body' => '<h3>How to Measure</h3><p>Use a measuring tape and measure over light clothing.</p><h3>Topwear (T-Shirts, Polos, Shirts)</h3><table><thead><tr><th>Size</th><th>Chest (inches)</th><th>Length (inches)</th><th>Shoulder (inches)</th></tr></thead><tbody><tr><td>S</td><td>36-38</td><td>26-27</td><td>16-17</td></tr><tr><td>M</td><td>38-40</td><td>27-28</td><td>17-18</td></tr><tr><td>L</td><td>40-42</td><td>28-29</td><td>18-19</td></tr><tr><td>XL</td><td>42-44</td><td>29-30</td><td>19-20</td></tr><tr><td>XXL</td><td>44-46</td><td>30-31</td><td>20-21</td></tr><tr><td>3XL</td><td>46-48</td><td>31-32</td><td>21-22</td></tr></tbody></table><h3>Bottomwear (Pants, Jeans, Trousers)</h3><table><thead><tr><th>Size</th><th>Waist (inches)</th><th>Hip (inches)</th><th>Inseam (inches)</th></tr></thead><tbody><tr><td>28</td><td>28-29</td><td>36-37</td><td>31-32</td></tr><tr><td>30</td><td>30-31</td><td>38-39</td><td>31-32</td></tr><tr><td>32</td><td>32-33</td><td>40-41</td><td>31-32</td></tr><tr><td>34</td><td>34-35</td><td>42-43</td><td>31-32</td></tr><tr><td>36</td><td>36-37</td><td>44-45</td><td>31-32</td></tr><tr><td>38</td><td>38-39</td><td>46-47</td><td>31-32</td></tr><tr><td>40</td><td>40-41</td><td>48-49</td><td>31-32</td></tr></tbody></table><h3>Panjabi Sizes</h3><table><thead><tr><th>Size</th><th>Chest (inches)</th><th>Length (inches)</th></tr></thead><tbody><tr><td>38</td><td>38</td><td>42</td></tr><tr><td>40</td><td>40</td><td>43</td></tr><tr><td>42</td><td>42</td><td>44</td></tr><tr><td>44</td><td>44</td><td>45</td></tr></tbody></table>',
                'is_active' => true,
                'meta_title' => 'Size Guide - R M Fashion House',
                'meta_description' => 'Complete size guide for men\'s clothing at R M Fashion House',
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrInsert(
                ['slug' => $page['slug']],
                $page
            );
        }

        $this->command?->info('Seeded '.count($pages).' static pages.');
    }
}
