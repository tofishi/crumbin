import json

# Paste your raw data as a multi-line string (tab-separated values)
raw_data = """
1	443700	DAILY NOTES	0	0	Default	divewailea	4001	701	D303	N
1	448821	Grand Wailea Guests - Complimentary Snorkel DemoComp Snorkel Demo	0	0	Default	divewailea	4001	701	D303	Y
1	448822	Introductory Snorkel Tour	0	0	Default	divewailea	4001	701	D303	Y
1	443699	Grand Wailea Guest - Complimentary Scuba DemoComp Scuba Demo	0	0	Default	divewailea	4001	701	D303	Y
1	443695	Bubblemaker	0	0	Default	divewailea	4001	701	D303	Y
1	443690	Discover SCUBA Dive (Pool & Ocean)Discover Scuba	0	0	Default	divewailea	4001	701	D303	Y
1	443683	Shore Dive - House Reef	0	0	Default	divewailea	4001	701	D303	Y
1	443686	Shore Dive – Off Site	0	0	Default	divewailea	4001	701	D303	Y
1	443687	Pool Refresher Dive	0	0	Default	divewailea	4001	701	D303	Y
1	443693	Night Shore Dive	0	0	Default	divewailea	4001	701	D303	Y
1	450286	Open Water Certification Course	0	0	Default	divewailea	4001	701	D303	Y
1	451540	Open Water Referral	0	0	Default	divewailea	4001	701	D303	Y
1	451545	Scuba Diver to OW Upgrade	0	0	Default	divewailea	4001	701	D303	Y
1	451554	Advanced Open Water Certification Course	0	0	Default	divewailea	4001	701	D303	Y
1	458967	Specialty Course	0	0	Default	divewailea	4001	701	D303	Y
1	486629	Gift Card	0	0	Default	divewailea	4001	701	D303	N
1	543536	Gear Rentals	0	0	Default	divewailea	4001	701	D303	N
2	439014	Molokini Deluxe Snorkel Sail	MOLOKINI DELUXE	MOLOKINI DELUXE	Alii Nui Charters	aliinuimaui	4000	702	D301	Y
2	630040	Molokini Wailea Resort Transportation	MOLOKINI WAILEA TRANS	MOLOKINI WAILEA TRANS	Alii Nui Charters	aliinuimaui	4000	702	D301	N
2	629981	Molokini West Maui Transportation	MOLOKINI WEST TRANS	MOLOKINI WEST TRANS	Alii Nui Charters	aliinuimaui	4000	702	D301	N
2	553114	Turtles & Tacos Snorkel	TURTLES & TACOS	TURTLES & tACOS	Alii Nui Charters	aliinuimaui	4000	702	D301	Y
2	637770	Turtles & Tacos Wailea Resort Transportation	T&T WAILEA TRANS	T&T WAILEA TRANS	Alii Nui Charters	aliinuimaui	4000	702	D301	N
2	627029	Maui Culture & Cocktail Sail	CULTURE & COCKTAIL	CULTURE & COCKTAIL	Alii Nui Charters	aliinuimaui	4000	702	D301	Y
2	637772	Culture & Cocktail Wailea Resort Transportation	C&C WAILEA TRANS	C&C WAILEA TRANS	Alii Nui Charters	aliinuimaui	4000	702	D301	N
2	472325	Day's End Sunset Sail	SUNSET SAIL	SUNSET SAIL	Alii Nui Charters	aliinuimaui	4000	702	D301	Y
2	637773	Day's End Wailea Resort Transportation	DAYS END WAILEA TRANS	DAYS END WAILEA TRANS	Alii Nui Charters	aliinuimaui	4000	702	D301	N
2	549808	Royal Sunset Dinner Sail	ROYAL SUNSET	0	Alii Nui Charters	aliinuimaui	4000	702	D301	Y
2	632968	Royal Sunset Wailea Resort Transportation	RSS WAILEA TRANS	0	Alii Nui Charters	aliinuimaui	4000	702	D301	N
2	439079	Catamaran Private Charter	CAT PRIVATE CHARTER	0	Alii Nui Charters	aliinuimaui	4000	702	D301	Y
2	575695	Ali'i Nani Private Charter	NANI PRIVATE CHARTER	0	Nani	aliinuimaui	4000	706	D305	Y
2	629992	Ali'i Nui Private Charter	NUI PRIVATE CHARTER	0	Nani	aliinuimaui	4000	706	D305	Y
2	439056	Catamaran Whale Watch	CAT WHALE WATCH	0	Alii Nui Charters	aliinuimaui	4000	702	D301	Y
2	637771	Whale Watch Wailea Resort Transportation	WHALE WATCH WAILEA TRANS	0	Alii Nui Charters	aliinuimaui	4000	702	D301	N
2	630393	Private Transportation	PVT TRANS	0	Alii Nui Charters	aliinuimaui	4000	702	D301	N
2	486626	Gift Card	0	0	Alii Nui Charters	aliinuimaui	4000	702	D301	N
2	439511	4th of July Fireworks Dinner	4TH OF JULY ROYAL SUNSET	0	Alii Nui Charters	aliinuimaui	4000	702	D301	Y
2	522076	Thanksgiving Royal Sunset Dinner	THANKSGIVING ROYAL SUNSET	0	Alii Nui Charters	aliinuimaui	4000	702	D301	Y
2	439588	Holiday Santa Sail	SANTA SAIL	0	Alii Nui Charters	aliinuimaui	4000	702	D301	Y
2	585170	Holiday Brunch Sail	HOLIDAY BRUNCH	0	Alii Nui Charters	aliinuimaui	4000	702	D301	Y
2	585168	Christmas Royal Sunset Dinner	CHRISTMAS ROYAL SUNSET	0	Alii Nui Charters	aliinuimaui	4000	702	D301	Y
2	439474	New Year's Eve Fireworks Sail	NYE FIREWORKS	0	Alii Nui Charters	aliinuimaui	4000	702	D301	Y
2	439465	Valentine's Royal Sunset Dinner	VALENTINE'S ROYAL SUNSET	0	Alii Nui Charters	aliinuimaui	4000	702	D301	Y
2	452395	Maui Songwriters Festival Snorkel & Whale Watch	MAUI SONGWRITERS SNORKEL	0	Alii Nui Charters	aliinuimaui	4000	702	D301	Y
2	495308	Molokini Snorkel Transportation	MOLOKINI TRANS	0	Alii Nui Charters	aliinuimaui	4000	702	D301	N
2	553757	Turtles & Tacos Transportation	T&T TRANS	0	Alii Nui Charters	aliinuimaui	4000	702	D301	N
2	505252	Whale Watch Transportation	WW TRANS	0	Alii Nui Charters	aliinuimaui	4000	702	D301	N
2	495334	Days End Sunset Transportation	SUNSET SAIL TRANS	0	Alii Nui Charters	aliinuimaui	4000	702	D301	N
2	553768	Royal Sunset Transportation	RSS TRANS	0	Alii Nui Charters	aliinuimaui	4000	702	D301	N
2	499578	Extra Boat Charter	EXTRA BOAT CHARTER	0	Alii Nui Charters	aliinuimaui	4000	702	D301	N
2	577080	Merchandise	0	0	Alii Nui Charters	aliinuimaui	4003	702	D301	N
2	439491	Afternoon Turtle Snorkel	AN PM SNORKEL	0	Alii Nui Charters	aliinuimaui	4000	702	D301	Y
2	495323	Ali'i Nui Afternoon Transportation	AN PM TRANS	0	Alii Nui Charters	aliinuimaui	4000	702	D301	N
2	439058	Ali'i Nui Royal Sunset Dinner Cruise	AN ROYAL SUNSET	0	Alii Nui Charters	aliinuimaui	4000	702	D301	Y
2	553769	Royal Champagne Brunch Sail	ROYAL BRUNCH	0	Alii Nui Charters	aliinuimaui	4000	702	D301	Y
2	584754	Turtles and Tacos	NCL - Turtles and Tacos	0	Alii Nui Charters	aliinuimaui	4000	702	D285	Y
2	584758	Whales, Ales & Cocktails	NCL - Whales, Ales & Cocktails	0	Alii Nui Charters	aliinuimaui	4000	702	D285	Y
2	584759	Craft Cocktail Sip & Sunset	NCL - Sunset	0	Alii Nui Charters	aliinuimaui	4000	702	D285	Y
2	586599	Catamaran Private Charter [NEW]	CAT PRIVATE CHARTER	0	Alii Nui Charters	aliinuimaui	4000	702	D301	Y
2	588232	Holiday Party	0	0	Alii Nui Charters	aliinuimaui	4000	702	D301	Y
2	598228	Full Moon Party	FULL MOON PARTY	0	Alii Nui Charters	aliinuimaui	4000	702	D301	Y
3	64477	Mimosa Morning Snorkel Sail	0	0	Default	keywestsebago	4000	300	D120	Y
3	64468	Island T'ing	0	0	Default	keywestsebago	4000	300	D120	Y
3	416288	Locals Lounge	0	0	Default	keywestsebago	4000	300	D120	Y
3	545501	Double Stop Snorkel & Dolphin Watch	0	0	Default	keywestsebago	4000	300	D120	Y
3	571591	Ragin' Cajun Seafood Snorkel	0	0	Default	keywestsebago	4000	300	D120	Y
3	64475	Key West Afternoon Snorkel	0	0	Default	keywestsebago	4000	300	D120	Y
3	577266	Sandbar Safari	0	0	Default	keywestsebago	4000	300	D120	Y
3	524007	Dolphin Watch	0	0	Default	keywestsebago	4000	300	D120	Y
3	64481	Captain's Choice Dolphin Watch Sunset Sail	0	0	Default	keywestsebago	4000	300	D120	Y
3	64486	Land's End Sunset Sail	0	0	Default	keywestsebago	4000	300	D120	Y
3	64485	Catamaran Champagne Sunset Sail	0	0	Default	keywestsebago	4000	300	D120	Y
3	577267	Tipsy Tiki Sunset Cruise	0	0	Default	keywestsebago	4000	300	D120	Y
3	605818	4th of July Tipsy Tiki Fireworks Sail	0	0	Default	keywestsebago	4000	300	D120	Y
3	291174	4th of July Lands' End Dinner & Fireworks Sail	0	0	Default	keywestsebago	4000	300	D120	Y
3	291175	4th of July Champagne, Dinner & Fireworks Sail	0	0	Default	keywestsebago	4000	300	D120	Y
3	319038	Private Charter - 37' Axopar	0	0	Default	keywestsebago	4000	300	D120	Y
3	65891	Gift Card	0	0	Default	keywestsebago	4000	300	D120	N
3	600860	Blue Angels Key West Airshow Sandbar Viewing	0	0	Default	keywestsebago	4000	300	D120	Y
3	523813	Power Adventure	0	0	Default	keywestsebago	4000	300	D120	Y
3	64502	Parasailing - Seaport	0	0	Default	keywestsebago	4000	300	D120	Y
3	393710	Key West Jet Ski Tour	0	0	Default	keywestsebago	4000	300	D120	Y
3	555335	Sip & Chill	0	0	Default	keywestsebago	4000	300	D120	Y
3	64480	Merchandise	0	0	Default	keywestsebago	4003	300	D105	N
3	64479	Private Charter	0	0	Default	keywestsebago	4000	300	D120	Y
3	64484	Super Boat Races	0	0	Default	keywestsebago	4000	300	D120	Y
3	64471	Power Adventure	0	0	Default	keywestsebago	4000	300	D120	Y
3	66561	Catering & Gratuity	0	0	Default	keywestsebago	4004	300	D120	N
3	66591	Lighted Boat Parade	0	0	Default	keywestsebago	4000	300	D120	Y
3	393138	On-Board Premium Liquor Upgrade	0	0	Default	keywestsebago	4000	300	D120	N
3	402882	On-Board Full Liquor Upgrade	0	0	Default	keywestsebago	4000	300	D120	N
3	410272	Bicycle Rental - Margaritaville	0	0	Default	keywestsebago	4002	300	D120	N
3	410464	Bicycle Rental - Havana Cabana	0	0	Default	keywestsebago	4002	300	D120	N
3	545049	Test Monster	0	0	Default	keywestsebago	4000	300	D120	N
3	591874	MVAS Ragin Cajun	0	0	Default	keywestsebago	4000	300	D120	Y
3	591892	MVAS Sandbar	0	0	Default	keywestsebago	4000	300	D120	Y
3	601079	Full Moon Cruise	0	0	Default	keywestsebago	4000	300	D120	Y
3	602234	Tropical Tiki Sandbar Escape	0	0	Default	keywestsebago	4000	300	D120	Y
3	609226	Rock the Cat	0	0	Default	keywestsebago	4000	300	D120	Y
4	308791	Grace Bay Snorkel Sail	0	0	Default	ritzcarlton-tcwatersports	4000	600	D282	Y
4	312104	Deluxe Half-Day Reef Snorkel	0	0	Default	ritzcarlton-tcwatersports	4000	600	D240	Y
4	308796	Sip & Safari	0	0	Default	ritzcarlton-tcwatersports	4000	600	D240	Y
4	308798	Signature Sunset Sail	0	0	Default	ritzcarlton-tcwatersports	4000	600	D240	Y
4	419277	Deluxe Sunset & Saxophone Sail	0	0	Default	ritzcarlton-tcwatersports	4000	600	D240	Y
4	511555	Christmas Snorkel Sail	0	0	Default	ritzcarlton-tcwatersports	4000	600	D240	Y
4	511559	Boxing Day BBQ Snorkel Sail	0	0	Default	ritzcarlton-tcwatersports	4000	600	D240	Y
4	338220	Lady Grace New Years Eve Fireworks Sail	0	0	Default	ritzcarlton-tcwatersports	4000	600	D240	Y
4	513961	Private NYE Champagne Sail	0	0	Default	ritzcarlton-tcwatersports	4000	600	D240	Y
4	309738	Private Sailing Lessons	0	0	Default	ritzcarlton-tcwatersports	4001	500	D230	N
4	339713	American Sailing Association Certification Course	0	0	Default	ritzcarlton-tcwatersports	4001	500	D230	N
4	308799	Luxury Private Charter	0	0	Default	ritzcarlton-tcwatersports	4000	600	D240	Y
4	309740	Gear Rental	0	0	Default	ritzcarlton-tcwatersports	4003	500	D230	N
4	327177	Complimentary Resort Activities	0	0	Default	ritzcarlton-tcwatersports	4001	500	D230	N
4	334161	Complimentary Bicycle Use	0	0	Default	ritzcarlton-tcwatersports	4001	500	D230	N
4	339730	Ritz Kids Watersports Program	0	0	Default	ritzcarlton-tcwatersports	4001	500	D230	N
4	346262	Out of Bounds Sailing	0	0	Default	ritzcarlton-tcwatersports	4001	500	D230	N
4	349873	Residential Sailing Camp	0	0	Default	ritzcarlton-tcwatersports	4001	500	D230	N
4	479982	Hobie Taxi	0	0	Default	ritzcarlton-tcwatersports	4001	500	D230	N
4	316606	OUTSIDE VENDOR - Big Blue Collective	0	0	Default	ritzcarlton-tcwatersports	4002	500	D230	N
4	316614	OUTSIDE VENDOR - Mac & Cheese Adventures	0	0	Default	ritzcarlton-tcwatersports	4002	500	D230	N
4	319746	OUTSIDE VENDOR - BiteMe	0	0	Default	ritzcarlton-tcwatersports	4002	500	D230	N
4	335881	OUTSIDE VENDOR - Rent-A-Ski	0	0	Default	ritzcarlton-tcwatersports	4002	500	D230	N
4	338006	OUTSIDE VENDOR - Surfside	0	0	Default	ritzcarlton-tcwatersports	4002	500	D230	N
4	340281	OUTSIDE VENDOR - Caribbean Cruisin'	0	0	Default	ritzcarlton-tcwatersports	4002	500	D230	N
4	416328	OUTSIDE VENDOR - Caicos Island Charters	0	0	Default	ritzcarlton-tcwatersports	4002	500	D230	N
4	460439	Outside Vendor - Get To Know Provo	0	0	Default	ritzcarlton-tcwatersports	4002	500	D230	N
4	507676	OUTSIDE VENDOR - Catch The Wave	0	0	Default	ritzcarlton-tcwatersports	4002	500	D230	N
4	316612	OUTSIDE VENDOR - Okeanos Charters	0	0	Default	ritzcarlton-tcwatersports	4002	500	D230	N
4	544974	Outside Vendor - Unique Tours	0	0	Default	ritzcarlton-tcwatersports	4002	500	D230	N
4	322079	Inside Transportation (Trans Palm)	0	0	Default	ritzcarlton-tcwatersports	4002	500	D230	N
4	438525	Inside Transportation (Top Class)	0	0	Default	ritzcarlton-tcwatersports	4002	500	D230	N
4	458820	Inside Transportation (Uptown)	0	0	Default	ritzcarlton-tcwatersports	4002	500	D230	N
4	431151	OUTSIDE VENDOR - Top Class Transportation	0	0	Default	ritzcarlton-tcwatersports	4002	500	D230	N
4	431149	OUTSIDE VENDOR - Uptown Transportation	0	0	Default	ritzcarlton-tcwatersports	4002	500	D230	N
4	479504	OUTSIDE VENDOR - Skypass	0	0	Default	ritzcarlton-tcwatersports	4002	500	D230	N
4	380475	Off-Site Events	0	0	Default	ritzcarlton-tcwatersports	2301	500	D241	N
4	370685	Gift Card	0	0	Default	ritzcarlton-tcwatersports	4000	600	D240	N
4	479983	Red Hospitality Summer Camp	Red Hospitality Summer Sailing Camp	0	Default	ritzcarlton-tcwatersports	4001	500	D230	N
4	427857	Kayak & SUP Lessons	0	0	Default	ritzcarlton-tcwatersports	4001	500	D230	N
4	543533	Outside Vendor - Turks Off-Road (ATV/UTV)	0	0	Default	ritzcarlton-tcwatersports	4002	500	D230	N
4	551124	Luxury Sunset Sail	0	0	Default	ritzcarlton-tcwatersports	4000	600	D240	Y
4	551125	Afternoon Snorkel Sail	0	0	Default	ritzcarlton-tcwatersports	4000	600	D240	Y
4	308795	Afternoon Snorkel Eco Tour	0	0	Default	ritzcarlton-tcwatersports	4000	600	D240	Y
4	493978	2-Hour Noon Snorkel	0	0	Default	ritzcarlton-tcwatersports	4000	600	D240	Y
4	561685	Island Brunch Escape	0	0	Default	ritzcarlton-tcwatersports	4000	600	D240	Y
4	577082	Merchandise	0	0	Default	ritzcarlton-tcwatersports	4003	500	D240	N
5	575804	Tacos and Tequila Half Day Reef Snorkel Sail	0		Default	caicosluxurycharters	4000	600	D240	Y
5	581995	Full Day Seafood Snorkel Sail & Island BBQ	0		Default	caicosluxurycharters	4000	600	D240	Y
5	581993	Champagne Brunch Sail	0		Default	caicosluxurycharters	4000	600	D240	Y
5	575800	Lands End Luxury Sunset Sail	0		Default	caicosluxurycharters	4000	600	D240	Y
5	590720	Deluxe Sunset & Saxophone Sail	0		Default	caicosluxurycharters	4000	600	D240	Y
5	581996	Legends Sunset Dinner Sail	0		Default	caicosluxurycharters	4000	600	D240	Y
5	605169	Grace Bay Snorkel Sail	0		Default	caicosluxurycharters	4000	600	D282	Y
5	605512	Deluxe Half-Day Reef Snorkel	0		Default	caicosluxurycharters	4000	600	D240	Y
5	605523	Signature Sunset Sail	0		Default	caicosluxurycharters	4000	600	D240	Y
5	605540	Deluxe Sunset & Saxophone Sail	0		Default	caicosluxurycharters	4000	600	D240	Y
5	627718	North Caicos Elite Island Experience	0		Default	caicosluxurycharters	4000	600	D240	Y
5	583016	Luxury Private Charter	0		Default	caicosluxurycharters	4000	600	D240	Y
5	573524	1 Hour Jet Ski Tour	0		Default	caicosluxurycharters	4000	600	D230	Y
5	573883	2 Hour Jet Ski Tour	0		Default	caicosluxurycharters	4000	600	D230	Y
5	573884	4 Hour Jet Ski Tour	0		Default	caicosluxurycharters	4000	600	D230	Y
5	573887	Axopar 37' Private Charter - Full Day	0		Default	caicosluxurycharters	4000	600	D240	Y
5	573894	Axopar 37' Private Charter - Half Day	0		Default	caicosluxurycharters	4000	600	D240	Y
5	573895	Axopar 37' Private Charter - Quarter Day	0		Default	caicosluxurycharters	4000	600	D240	Y
5	586200	Axopar 37’ Private Charter – GBR Express	0		Default	caicosluxurycharters	4000	600	D282	Y
5	594690	Private NYE Champagne Sail	0		Default	caicosluxurycharters	4000	600	D240	Y
5	575691	Gift Card	0		Default	caicosluxurycharters	4000	600	D240	N
5	573905	OUTSIDE VENDOR - Big Blue Collective	0		Default	caicosluxurycharters	4002	500	D230	N
5	573936	OUTSIDE VENDOR - Mac & Cheese Adventures	0		Default	caicosluxurycharters	4002	500	D230	N
5	573999	OUTSIDE VENDOR - Caribbean Cruisin'	0		Default	caicosluxurycharters	4002	500	D230	N
5	574009	OUTSIDE VENDOR - Caicos Island Charters	0		Default	caicosluxurycharters	4002	500	D230	N
5	574024	OUTSIDE VENDOR - Get To Know Provo	0		Default	caicosluxurycharters	4002	500	D230	N
5	574029	OUTSIDE VENDOR - Catch The Wave	0		Default	caicosluxurycharters	4002	500	D230	N
5	574038	OUTSIDE VENDOR - Unique Tours	0		Default	caicosluxurycharters	4002	500	D230	N
5	575819	OUTSIDE VENDOR - Turks Off-Road (ATV/UTV)	0		Default	caicosluxurycharters	4002	500	D230	N
5	634375	OUTSIDE VENDOR - EcoBikes	0		Default	caicosluxurycharters	4002	500	D230	N
5	574045	OUTSIDE VENDOR - Top Class Transportation	0		Default	caicosluxurycharters	4002	500	D230	N
5	574052	OUTSIDE VENDOR - Uptown Transportation	0		Default	caicosluxurycharters	4002	500	D230	N
5	574053	OUTSIDE VENDOR - Skypass	0		Default	caicosluxurycharters	4002	500	D230	N
5	613696	OUTSIDE VENDOR - Pure Energy	0		Default	caicosluxurycharters	4002	500	D230	N
5	635303	OUTSIDE VENDOR - Turks Tours	0		Default	caicosluxurycharters	4002	500	D230	N
5	574041	Inside Transportation (Trans Palm)	0		Default	caicosluxurycharters	4002	500	D230	N
5	574042	Inside Transportation (Top Class)	0		Default	caicosluxurycharters	4002	500	D230	N
5	574043	Inside Transportation (Uptown)	0		Default	caicosluxurycharters	4002	500	D230	N
5	625602	Outside Vendor - Kenard Cruises	0		Default	caicosluxurycharters	4002	500	D230	N
5	574055	Off-Site Events	0		Default	caicosluxurycharters	2301	500	D241	N
6	276276	Lime Out Snorkel Sail	Westin - Lime Out Snorkel Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D170	Y
6	57772	PiZZA Pi Snorkel	Westin - Pizza Pi Snorkel Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D170	Y
6	10975	Picnic Snorkel Sail	Westin - Picnic Snorkel Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D170	Y
6	271721	Lovango Snorkel Sail	Westin - Lovango Snorkel Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D170	Y
6	231375	Lime Out Snorkel	Westin - Lime Out Snorkel	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D170	Y
6	10966	Discover Jost Van Dyke - British Virgin Islands	Westin - Discover Jost	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D170	Y
6	10949	Discover The Baths of Virgin Gorda - British Virgin Islands	Westin - Discover the Baths	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D170	Y
6	10995	Days End Sunset Sail	Westin - Sunset Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D170	Y
6	271749	Dinner Sail to Lovango	Westin - Lovango Dinner Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D170	Y
6	231376	Island Power Adventure	Westin - Power Adventure	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D170	Y
6	491003	Guided Jet Ski Tours	Westin - Jet Ski Tour	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D170	Y
6	353281	Lime Out Snorkel Sail	Ritz - Lime Out Snorkel Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	12000	PiZZA Pi Snorkel Sail	Ritz - Pizza Pi Snorkel	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	268925	Maho Bay Turtle Snorkel Sail	Ritz - Maho Snorkel Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	377253	Best of St. John Sail - Sail, Snorkel & Shop	Ritz - Best of St. John Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	11995	Discover Jost Van Dyke - British Virgin Islands	Ritz - Discover Jost	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	12001	Discover The Baths of Virgin Gorda - British Virgin Islands	Ritz - Discover the Baths	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	232429	Lime Out Snorkel	Ritz - Lime Out Snorkel	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	11999	Days End Sunset Sail	Ritz - Sunset Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	11996	Dinner Sail to St. John	Ritz - St. John Dinner Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	271748	Dinner Sail to Lovango	Ritz - Lovango Dinner Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	527625	Legends Luxury Dinner Sail	Ritz - Dinner Sail (On-Board)	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	563133	Picnic Snorkel Sail	Ritz - Picnic Snorkel Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	590936	St. John Water Taxi	St. John Water Taxi	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	232738	Lime Out Snorkel Sail	Cruz Bay - Lime Out Snorkel Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D175	Y
6	11997	Days End Sunset Sail	Cruz Bay - Sunset Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D175	Y
6	334190	Lime Out Snorkel	Westin - Lime Out Snorkel Jost Boat	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D170	Y
6	334191	PiZZA Pi Snorkel	Cruz Bay - Pizza Pi Snorkel Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D175	Y
6	314907	Picnic Snorkel Sail	Cruz Bay - Picnic Snorkel Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D175	Y
6	306470	Scout Rental	0	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D170	Y
6	316901	Private 37' Axopar Charter	0	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	0	Y
6	11865	Private Yacht Charter	0	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	0	Y
6	448377	Private 37' Boston Whaler	0	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	0	Y
6	469720	Private VanDutch 40' Luxury Yacht Charter	0	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	0	Y
6	511898	Private 42' Ultimate Boat	0	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	0	Y
6	268609	Island Chaser Private Yacht Charters	0	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	0	N
6	11993	Private Sailing Lessons	Ritz - Sailing Lessons	0	Cruz Bay Watersports	cruzbaywatersports	4001	200	D140	N
6	195725	Private Sailing Lessons	Westin - Sailing Lessons	0	Cruz Bay Watersports	cruzbaywatersports	4001	200	D160	N
6	11864	Snorkel and Beach Rentals	Westin - Rentals	0	Cruz Bay Watersports	cruzbaywatersports	4003	200	D161	N
6	30278	Cruz Bay Watersports Gift Cards	0	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D175	Y
6	268832	Afternoon Turtle Snorkel Sail	Westin - 1/2 Day Snorkel	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D170	Y
6	232739	Lime Out Snorkel	Red Hook & Cruz Bay - Lime Out Snorkel	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D175	Y
6	337592	Lovango Beach Party Dinner Sail	Westin - Lovango Beach Party Dinner Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D170	Y
6	245654	Picnic Snorkel Sail	Ritz - Picnic Snorkel	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	337031	Lovango Beach Party Dinner Sail	Ritz - Lovango Beach Party Dinner Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	279349	Lovango Lunch Sip & Sail	Westin - Lovango Sip & Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D170	Y
6	279350	Lovango Lunch Sip & Sail	Ritz - Lovango Sip & Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	209170	Lovango Snorkel Sail	Ritz - Lovango Snorkel Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	404900	Best of BVI	Cruz Bay - Best of BVI	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D175	Y
6	404901	Discover Jost Van Dyke	Cruz Bay - Discover Jost	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D175	Y
6	232427	Island Power Adventure	Ritz - Power Adventure	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	12125	Residence Club Watersports Pass	Residence Club Watersports Pass	0	Cruz Bay Watersports	cruzbaywatersports	4001	200	D145	N
6	218300	Residence Club Pool ONLY Pass	Residence Club Pool ONLY Pass	0	Cruz Bay Watersports	cruzbaywatersports	4001	200	D145	N
6	231373	Island T’ing: Hike, Snorkel & Sail	0	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D175	Y
6	233316	Island T’ing: Hike, Snorkel & Sail	Ritz - Island T'ing	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	156476	Jost Boat With The Most - Ritz	0	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	16826	Outside Vendor (20%)	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	12128	New Years Eve St. John Sail	Ritz - New Years Eve Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	144021	Ocean Runner Private Yacht Charters	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	11702	Low Key Watersports SCUBA Diving - Ritz	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	359965	Low Key Watersports SCUBA Diving - Westin	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	145903	Sonic Private Yacht Charters	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	145915	Obsidian/Onyx Private Yacht Charter	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	145912	Local Legend Private Yacht Charter	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	172389	Alliance Point Charters	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	172401	Mixed Bag Fishing Charter	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	212398	Abigail III Deep Sea Fishing	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	212395	Juggerknot	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	145905	Over The Line Charters Private Yacht Charters	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	11998	New Years Day Brunch Snorkel Sail	Ritz - Brunch Snorkel Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	335226	New Years Day Brunch Snorkel Sail	Westin - Brunch Snorkel Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D170	Y
6	311680	Lovango Sushi Sunday Sip & Sail	Ritz - Lovango Sushi Sunday	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	13882	Retail	0	0	Cruz Bay Watersports	cruzbaywatersports	N/A - Not in use/no revenue	200	N/A - Not in use/no revenue	N
6	112307	Ritz-Carlton- Hotel Guest Beach Pass	Ritz-Carlton- Hotel Guest Beach Pass	0	Cruz Bay Watersports	cruzbaywatersports	4001	200	D140	N
6	192558	Westin-Picnic Sail With Santa	0	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D170	Y
6	192559	Ritz-Picnic Sail With Santa	0	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	192822	Ritz Hotel Retail Credit Card Charges	0	0	Cruz Bay Watersports	cruzbaywatersports	4003	200	D140	N
6	12446	RentalsRitz - Rentals	0	0	Cruz Bay Watersports	cruzbaywatersports	4003	200	D140	N
6	192823	Ritz Club Retail Credit Card Charges	0	0	Cruz Bay Watersports	cruzbaywatersports	4003	200	D145	N
6	257981	Night Kayak- Westin, STJ	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D160	N
6	156481	Local Mocean Private Yacht Charters	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	203326	Lady Babs	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	172408	Ocean Surfari Fishing Charter	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	145914	Caribbean Alibi Private Yacht Charter	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	275861	Island Buddy Jeep Tours	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	276735	Beach Dive	Ritz - Beach Dive	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D140	Y
6	297207	Local Flavor Yacht Charters	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	303345	Boat T'ing VI	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	324826	Get On Board Charters	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	345750	Tropical Adventures Private Yacht Charters	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	344507	New Years Eve - Lovango Beach Party Dinner Sail	Westin - NYE Lovango Beach Party Dinner Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D170	Y
6	353282	Drift Charters	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	360408	Snorkel Gear Rental	0	0	Cruz Bay Watersports	cruzbaywatersports	4003	200	D160	N
6	360623	Wake Up VI	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	374071	Off-Site Events	0	0	Cruz Bay Watersports	cruzbaywatersports	2301	200	Blank	N
6	379121	Goodness Charters	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	23304	4th of July Firework Cruise	Westin - Firework Cruise	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D170	Y
6	12127	4th of July Firework Cruise	Ritz - Firework Cruise	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	622015	Frenchman's Reef 4th of July Fireworks	Frenchman's Reef - Firework Cruise	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D272	Y
6	387127	Vessel Haul-Out	0	0	Cruz Bay Watersports	cruzbaywatersports	N/A - Not in use/no revenue	200	N/A - Not in use/no revenue	N
6	397768	Full Moon Sail	Ritz - Full Moon Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	423237	Great Bay Snorkel Tour	Ritz - Snorkel Tour	0	Cruz Bay Watersports	cruzbaywatersports	4001	200	D140	N
6	423239	Great Bay Kayak Tour	Ritz - Kayak Tour	0	Cruz Bay Watersports	cruzbaywatersports	4001	200	D140	N
6	424862	Frenchman Morning Snorkel Sail	Frenchman's - AM Snorkel	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D272	Y
6	424876	Picnic Snorkel Sail	Frenchman's -Picnic Snorkel Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D272	Y
6	424874	Frenchman Afternoon Turtle Snorkel	Frenchman's - Afternoon Turtle Snorkel	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D272	Y
6	424875	Buck Island Snorkel Sail	Frenchman's - Buck Island Snorkel	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D272	Y
6	424877	Pizza Pi Snorkel Sail	Frenchman's - Pizza Pi Snorkel	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D272	Y
6	424878	Best of St. John - Sail | Snorkel | Shop	Frenchman's - Best of St. John	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D272	Y
6	606855	Lovango Beach Club Snorkel Sail	Frenchman's - Lovango Snorkel Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D272	Y
6	635962	Turtles & Tapas	Frenchman's -Turtles & Tapas	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D272	Y
6	232428	Lime Out Snorkel	Frenchman's - Lime Out Snorkel	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D272	Y
6	539277	Maho Bay Turtle Snorkel	Frenchman's - Maho Snorkel	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D272	Y
6	424879	Days End Sunset Sail	Frenchman's - Sunset	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D272	Y
6	573068	Rum + Rhythms Sunset Sail	Frenchman's - Rum + Rhythms Sunset	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D272	Y
6	424880	Legacy Dinner Sail	Frenchman's - Dinner Sail (On-Board)	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D272	Y
6	492066	Guided Jet Ski Tours	Frenchman's - Jet Ski Tour	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D272	Y
6	467545	Private Sailing Lessons	Frenchman's - Sailing Lessons	0	Cruz Bay Watersports	cruzbaywatersports	4001	200	D271	N
6	483293	Beach Day Pass	Frenchman's - Beach Day Pass	0	Cruz Bay Watersports	cruzbaywatersports	4001	200	D271	N
6	424881	Charlotte Amalie Dinner Sail	Frenchman's - Dinner Sail (In Town)	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D272	Y
6	563081	Dinner Sail to St. John	Frenchman's Reef - St. John Dinner Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D272	Y
6	487922	Night Kayak - Frenchman's Reef, STT	Frenchman's - Night Kayak	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D271	N
6	156464	Discover Jost Van Dyke - British Virgin Islands	Frenchmans - Discover Jost	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D272	Y
6	501947	St. John Shuttle - TO Cruz Bay, St. John	Frenchman's - St. John Shuttle TO Cruz Bay	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D272	Y
6	585087	Charlotte Amalie Lighted Boat Parade	Frenchman's - Boat Parade	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D272	Y
6	456458	Coral World Ocean Park	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	456478	Tree Limin' Extreme	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	456485	VI Eco Tours	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	469230	King Of The Wing Catamaran Cruise	0	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D175	Y
6	479115	One Caribbean Charters	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
6	508266	Private Airport Pickup	Transportation - Private Airport Pickup	0	Transportation	cruzbaywatersports	4001	800	0	N
6	508279	Private Airport Dropoff	Transportation - Private Airport Dropoff	0	Transportation	cruzbaywatersports	4001	800	0	N
6	508328	Shared Airport Shuttle FROM Airport	Transportation - Shared Airport Pickup	0	Transportation	cruzbaywatersports	4001	800	0	N
6	508335	Shared Airport Shuttle FROM Frenchman’s Reef	Transportation - Shared Airport Dropoff	0	Transportation	cruzbaywatersports	4001	800	0	N
6	508291	Private Hourly SUV Chauffeuring	Transportation - Private Hourly SUV	0	Transportation	cruzbaywatersports	4001	800	0	N
6	512672	Private Hourly Van Chauffeuring	Transportation - Private Hourly Van	0	Transportation	cruzbaywatersports	4001	800	0	N
6	505042	DMC Transportation	Transportation - DMC	0	Transportation	cruzbaywatersports	2301	800	Blank	N
6	558638	VIPDS- Transportation	0	0	Transportation	cruzbaywatersports	2301	800	Blank	N
6	502102	Donation	0	0	Cruz Bay Watersports	cruzbaywatersports	N/A - Not in use/no revenue	200	N/A - Not in use/no revenue	N
6	560917	Outside Transportation - Chris Taxi	0	0	Cruz Bay Watersports	cruzbaywatersports	2301	200	Blank	N
6	434085	Healing Hands Worldwide Sunset Sail	0	0	Cruz Bay Watersports	cruzbaywatersports	2301	200	Blank	N
6	488908	Kayak, Hike & Snorkel Tour	TMA - Kayak, Hike & Snorkel Tour	0	Cruz Bay Watersports	cruzbaywatersports	2301	200	Blank	N
6	488909	AGA - Buck Island Snorkel Sail	AGA - Buck Island Snorkel Sail	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D275	Y
6	490993	AGA - Coral World General Admission	AGA - Coral World General Admission	0	Cruz Bay Watersports	cruzbaywatersports	2301	200	Blank	N
6	490987	AGA - Zipline Tour	AGA - Zipline Tour	0	Cruz Bay Watersports	cruzbaywatersports	2301	200	Blank	N
6	577081	Merchandise	0	0	Cruz Bay Watersports	cruzbaywatersports	N/A - Not in use/no revenue	200	N/A - Not in use/no revenue	N
6	583449	St. John Luxury Yacht Sail & Honeymoon Beach Snorkel Expedition	NCL - Honeymoon Beach	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D285	Y
6	583450	Turtles and Tacos Snorkeling Experience	NCL - Turtles and Tacos	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D285	Y
6	583452	Exclusive VIP Champagne Sunset Sailing Experience	NCL - Champagne Sunset	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D285	Y
6	583555	Water Island Rum and Reggae Sightseeing Adventure	NCL - Rum and Reggae (Water Island)	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D285	Y
6	583559	Buck Island Premium Shipwreck Snorkel Adventure	NCL - Buck Island	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D285	Y
6	583570	St. John Self Explorer	NCL - STJ Explorer	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D285	Y
6	619999	Turtles and Tacos Snorkeling Experience (ROYAL)	ROYAL - Turtles and Tacos	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D285	Y
6	620000	Water Island Rum and Reggae Sightseeing Adventure (ROYAL)	ROYAL - Rum and Reggae (Water Island)	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D285	Y
6	628556	Food Fair Water Taxi	0	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	629937	Food Fair Water Taxi Return Leg	0	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D150	Y
6	629935	St John Yacht Club End of the Season Sail	0	0	Cruz Bay Watersports	cruzbaywatersports	4000	200	D175	Y
6	630266	Neptune Fishing Adventures	0	0	Cruz Bay Watersports	cruzbaywatersports	4002	200	D175	N
""".strip()

# Split lines and create array
lines = raw_data.split("\n")
json_array = []

for line in lines:
    parts = line.strip().split("\t")
    if len(parts) == 11:
        parts[-1] = parts[-1].strip()
        parts.append("active")  # Append 'active' at the end
        # Convert numeric strings where needed
        formatted = []
        for i, value in enumerate(parts):
            if i in [0, 1, 7, 8]:  # Convert specific indexes to integers
                try:
                    formatted.append(int(value))
                except:
                    formatted.append(value)
            else:
                formatted.append(value)
        json_array.append(formatted)

# Convert to JSON string
json_output = json.dumps(json_array, indent=2)

# Print the result to terminal
print(json_output)

# Optional: Write to file
 
with open("/tmp/output.json", "w") as f:
    f.write(json_output)
