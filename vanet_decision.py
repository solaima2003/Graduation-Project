import sys
import json
import math
import csv
import os
import traci

WINDOWS_IP = "172.28.166.175"
PORT = 4001

# مسار مجلد XAMPP لكتابة CSV
CSV_PATH = "C:\\xampp\\htdocs\\uber\\"

def calculate_distance(lat1, lon1, lat2, lon2):
    R = 6371000
    phi1, phi2 = math.radians(lat1), math.radians(lat2)
    dphi = math.radians(lat2 - lat1)
    dlambda = math.radians(lon2 - lon1)
    a = math.sin(dphi/2)**2 + math.cos(phi1)*math.cos(phi2)*math.sin(dlambda/2)**2
    return R * 2 * math.atan2(math.sqrt(a), math.sqrt(1-a))

def get_network_quality(distance_m):
    if distance_m < 100:   return "Excellent", 2
    elif distance_m < 200: return "Good",      8
    elif distance_m < 300: return "Fair",      15
    else:                  return "Poor",      35

def write_csv_files(positions_rows, v2v_rows, stats_rows):
    """يكتب النتائج على CSV في مجلد XAMPP"""
    
    # vehicle_positions.csv
    with open(CSV_PATH + "vehicle_positions.csv", "w", newline='') as f:
        w = csv.writer(f)
        w.writerow(["time", "id", "x", "y", "lat", "lon", "speed", "quality", "delay"])
        w.writerows(positions_rows)

    # v2v_links.csv
    with open(CSV_PATH + "v2v_links.csv", "w", newline='') as f:
        w = csv.writer(f)
        w.writerow(["time", "veh_i", "veh_j", "distance"])
        w.writerows(v2v_rows)

    # network_stats.csv
    with open(CSV_PATH + "network_stats.csv", "w", newline='') as f:
        w = csv.writer(f)
        w.writerow(["stat", "value"])
        w.writerows(stats_rows)

def main():
    if len(sys.argv) < 3:
        print(json.dumps({"error": "Missing arguments"}))
        return

    start = sys.argv[1].split(',')
    end   = sys.argv[2].split(',')
    user_lat = float(start[0].strip())
    user_lon = float(start[1].strip())

    try:
        traci.init(port=PORT, host=WINDOWS_IP, numRetries=5)

        nearest_car   = None
        min_distance  = float('inf')
        all_vehicles  = {}
        quality_count = {"Excellent": 0, "Good": 0, "Fair": 0, "Poor": 0}

        # بيانات CSV
        positions_rows = []
        v2v_rows       = []
        trajectories   = {}
        stats_per_step = []

        for step in range(50):
            traci.simulationStep()
            vehicles = traci.vehicle.getIDList()
            step_delays = []
            step_positions = {}  # لحساب V2V links

            for veh_id in vehicles:
                x, y  = traci.vehicle.getPosition(veh_id)
                speed = traci.vehicle.getSpeed(veh_id)
                lon, lat = traci.simulation.convertGeo(x, y)
                dist = calculate_distance(user_lat, user_lon, lat, lon)
                quality, delay = get_network_quality(dist)
                quality_count[quality] += 1
                step_delays.append(delay)

                # حفظ للـ CSV
                positions_rows.append([step, veh_id, round(x,2), round(y,2),
                                        round(lat,6), round(lon,6),
                                        round(speed,1), quality, delay])

                step_positions[veh_id] = (lat, lon)

                # حفظ trajectory
                if veh_id not in trajectories:
                    trajectories[veh_id] = []
                trajectories[veh_id].append({
                    "step": step,
                    "lat":  round(lat, 6),
                    "lon":  round(lon, 6),
                    "speed": round(speed, 1),
                    "quality": quality,
                    "delay": delay
                })

                all_vehicles[veh_id] = {
                    "lat": round(lat,6), "lon": round(lon,6),
                    "speed": round(speed,1), "distance_m": round(dist,1),
                    "network_quality": quality, "delay_ms": delay
                }

                if dist < min_distance:
                    min_distance = dist
                    nearest_car = {
                        "id": veh_id,
                        "lat": round(lat,6), "lon": round(lon,6),
                        "speed": round(speed,1),
                        "distance_m": round(dist,1),
                        "eta_seconds": round(dist / max(speed, 1), 1),
                        "network_quality": quality,
                        "delay_ms": delay
                    }

            # حساب V2V links (كل سيارتين بمسافة < 300m)
            veh_list = list(step_positions.keys())
            for i in range(len(veh_list)):
                for j in range(i+1, len(veh_list)):
                    vi, vj = veh_list[i], veh_list[j]
                    d = calculate_distance(
                        step_positions[vi][0], step_positions[vi][1],
                        step_positions[vj][0], step_positions[vj][1]
                    )
                    if d < 300:  # V2V range
                        v2v_rows.append([step, vi, vj, round(d, 1)])

            # إحصائيات كل step
            if step_delays:
                stats_per_step.append({
                    "step": step,
                    "vehicles": len(vehicles),
                    "avg_delay": round(sum(step_delays)/len(step_delays), 1)
                })

        traci.close()

        # كتابة CSV files
        total_v2v = len(v2v_rows)
        avg_delay_all = round(
            sum(r["avg_delay"] for r in stats_per_step) / max(len(stats_per_step), 1), 1
        )
        stats_summary = [
            ["total_vehicles",  len(all_vehicles)],
            ["total_steps",     50],
            ["total_v2v_links", total_v2v],
            ["avg_delay_ms",    avg_delay_all],
            ["excellent_count", quality_count["Excellent"]],
            ["good_count",      quality_count["Good"]],
            ["fair_count",      quality_count["Fair"]],
            ["poor_count",      quality_count["Poor"]],
        ]
        write_csv_files(positions_rows, v2v_rows, stats_summary)

        print(json.dumps({
            "status": "success",
            "nearest_car": nearest_car,
            "total_vehicles": len(all_vehicles),
            "network_quality_count": quality_count,
            "recommendation": "Optimal" if nearest_car and nearest_car["delay_ms"] <= 8 else "Acceptable",
            "trajectories": trajectories,
            "stats_per_step": stats_per_step,
            "csv_written": True   # ✅ تأكيد إن CSV اتكتب
        }))

    except Exception as e:
        print(json.dumps({"error": str(e)}))

if __name__ == "__main__":
    main()