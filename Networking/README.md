# Networking Configuration
This section documents the networking setup of my Ubuntu Server virtual machine used in this IT lab.
The goal was to ensure reliable connectivity, proper DNS resolution, and a clear understanding of both DHCP and static IP configuration in a NAT-based virtual environment.
## Network Topology 
- Network mode: NAT
- Gateway: 192.168.174.2
- Ubuntu Server IP: 192.168.174.128
- DNS servers: 1.1.1.1, 8.8.8.8
## DHCP Configuration (Initial Setup)
Initially, the system was configured using DHCP, which automatically assigned:
- IP address
- Gateway
- DNS servers

**Commands used to verify DHCP assignment androuting:**
- ip a
- ip route 
![DHCP](screenshots/dhcp-ip.png)
## Static IP Configuration
Later, the system was configured with a static IP address using Netplan

![Static IP](screenshots/ip-static.png)

**The configuration was applied using:**
- sudo netplan apply
**Netplan configuration:**
````
network:
  version: 2
  ethernets:
    ens33:
      addresses:
        - 192.168.174.128/24
      dhcp4: false
      routes:
        - to: default
          via: 192.168.174.2
      nameservers:
        addresses:
          - 1.1.1.1
          - 8.8.8.8
````

## Connectivity Verification
To confirm that the network was fully functional, the following tests were performed:
- ping 192.168.174.2
- ping google.com
![Ping Test](screenshots/ping-test.png)

**Successful responses confirmed:**
- Gateway reachability
- Internet access
- Proper DNS resolution
## DNS Behavior and Troubleshooting
During the lab, DNS-related issues were intentionally and unintentionally encountered, which provided valuable troubleshooting experience. The system was able to reach external IP addresses (for example, 8.8.8.8) even when domain name resolution failed.

**Solution:**
The issue was resolved by manually correcting the resolver configuration:
- sudo vi **/etc/resolv.conf**
- nameserver: 8.8.8.8

After saving the file, DNS resolution immediately started working.
